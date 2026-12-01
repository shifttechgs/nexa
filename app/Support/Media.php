<?php

namespace App\Support;

/**
 * Photos are stored as a JPG plus a smaller WebP copy beside it. Pages show the WebP;
 * social cards (og:image) keep the JPG, which every link-preview crawler can read.
 */
class Media
{
    /** URL of the WebP copy of a public/images path if one exists, otherwise the file itself. */
    public static function url(string $path): string
    {
        $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $path);

        return asset('images/'.static::served($path));
    }

    /**
     * width="…" height="…" for an <img>, read from the file, so the browser can reserve
     * the space before the photo arrives (no layout shift). Empty if the file is missing.
     */
    public static function dimensions(string $path): string
    {
        static $cache = [];

        $size = $cache[$path] ??= @getimagesize(public_path('images/'.static::served($path))) ?: null;

        return $size ? sprintf('width="%d" height="%d"', $size[0], $size[1]) : '';
    }

    /**
     * srcset="…" sizes="…" for an <img>, when a 640px copy ("name-640.webp") sits beside the
     * full photo, so phones and narrow columns don't download the large original.
     */
    public static function srcset(string $path, string $sizes = '(min-width: 1024px) 40vw, 100vw'): string
    {
        $served = static::served($path);
        $small = preg_replace('/\.webp$/', '-640.webp', $served);
        if ($small === $served || ! is_file(public_path('images/'.$small))) {
            return '';
        }
        $width = @getimagesize(public_path('images/'.$served))[0] ?? null;

        return $width ? sprintf('srcset="%s 640w, %s %dw" sizes="%s"', asset('images/'.$small), asset('images/'.$served), $width, e($sizes)) : '';
    }

    /** Link previews (WhatsApp, LinkedIn, Facebook, X) show a 1.91:1 card; 1200x630 is the size they all expect. */
    public const CARD_WIDTH = 1200;

    public const CARD_HEIGHT = 630;

    /** Where the share card for a public/images path lives, relative to public/images. */
    public static function cardPath(string $path): string
    {
        return 'og/'.preg_replace('/\.\w+$/', '.jpg', $path);
    }

    /**
     * The image a link preview should use for a page photo, as [path relative to public/images,
     * width, height]: its 1200x630 card if `php artisan og:cards` has made one, otherwise the
     * photo itself with its real size, so crawlers can lay the card out on the first share.
     */
    public static function shareImage(string $path): array
    {
        $card = static::cardPath($path);
        if (is_file(public_path('images/'.$card))) {
            return [$card, static::CARD_WIDTH, static::CARD_HEIGHT];
        }

        $size = @getimagesize(public_path('images/'.$path)) ?: [null, null];

        return [$path, $size[0], $size[1]];
    }

    /** The file actually served for a path: its WebP copy if one exists. */
    protected static function served(string $path): string
    {
        $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $path);

        return $webp !== $path && is_file(public_path('images/'.$webp)) ? $webp : $path;
    }
}
