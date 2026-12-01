<?php

use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Support\Media;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 * Link-preview cards: every photo a page shares (product, service, article) cut to 1200x630
 * into public/images/og/, so WhatsApp, LinkedIn and Facebook show it whole instead of cropping
 * a portrait photo to a sliver. Run after adding a product, service or article with a new photo;
 * the cards are committed with the site.
 */
Artisan::command('og:cards {--force : Rebuild cards that already exist}', function () {
    $paths = collect()
        ->merge(Service::all()->map->imagePath())
        ->merge(Product::all()->map->imagePath())
        ->merge(Post::all()->map->imagePath())
        ->unique()
        ->values();

    [$cardW, $cardH] = [Media::CARD_WIDTH, Media::CARD_HEIGHT];
    $made = 0;

    foreach ($paths as $path) {
        $source = public_path('images/'.$path);
        $target = public_path('images/'.Media::cardPath($path));

        if (! is_file($source)) {
            $this->warn("Missing photo: {$path}");

            continue;
        }
        if (is_file($target) && ! $this->option('force')) {
            continue;
        }

        $image = @imagecreatefromstring(file_get_contents($source));
        if (! $image) {
            $this->warn("Can't read: {$path}");

            continue;
        }

        [$w, $h] = [imagesx($image), imagesy($image)];
        $card = imagecreatetruecolor($cardW, $cardH);

        // A product shot on white (all four corners near-white) is fitted whole onto a white
        // card: cropping it would cut the top and bottom off the product.
        $corners = [[2, 2], [$w - 3, 2], [2, $h - 3], [$w - 3, $h - 3]];
        $onWhite = collect($corners)->every(function ($xy) use ($image) {
            $rgb = imagecolorsforindex($image, imagecolorat($image, ...$xy));

            return min($rgb['red'], $rgb['green'], $rgb['blue']) >= 240;
        });

        if ($onWhite) {
            imagefill($card, 0, 0, imagecolorallocate($card, 255, 255, 255));
            $scale = min(($cardW * 0.9) / $w, ($cardH * 0.9) / $h);
            [$fitW, $fitH] = [(int) round($w * $scale), (int) round($h * $scale)];
            imagecopyresampled($card, $image, intdiv($cardW - $fitW, 2), intdiv($cardH - $fitH, 2), 0, 0, $fitW, $fitH, $w, $h);
        } else {
            // Scene photo: largest 1.91:1 area, centred. The whole width of a landscape shot,
            // the middle band of a portrait one.
            $cropW = min($w, (int) round($h * $cardW / $cardH));
            $cropH = (int) round($cropW * $cardH / $cardW);
            imagecopyresampled($card, $image, 0, 0, intdiv($w - $cropW, 2), intdiv($h - $cropH, 2), $cardW, $cardH, $cropW, $cropH);
        }

        @mkdir(dirname($target), 0755, true);
        imageinterlace($card, true);
        imagejpeg($card, $target, 82);
        imagedestroy($card);
        imagedestroy($image);

        $this->line(sprintf('%s  (%d KB)', Media::cardPath($path), filesize($target) / 1024));
        $made++;
    }

    $this->info("{$made} card(s) written to public/images/og.");
})->purpose('Build 1200x630 link-preview cards for page photos');
