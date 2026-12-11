<?php

namespace App\Support;

/**
 * Inline icons for the public homepage, in the same stroke style as the
 * pricing cards, so the page does not load Font Awesome.
 */
class Icons
{
    public static function html(string $name, int $size = 20, string $class = ''): string
    {
        $icons = self::icons();
        if (! isset($icons[$name])) {
            return '';
        }
        [$mode, $viewBox, $body] = $icons[$name];
        $classAttr = $class !== '' ? ' class="'.e($class).'"' : '';
        if ($mode === 'fill') {
            return '<svg'.$classAttr.' width="'.$size.'" height="'.$size.'" viewBox="'.$viewBox.'" aria-hidden="true" focusable="false">'.$body.'</svg>';
        }

        return '<svg'.$classAttr.' width="'.$size.'" height="'.$size.'" viewBox="'.$viewBox.'" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.$body.'</svg>';
    }

    private static function icons(): array
    {
        return [
            'house' => ['stroke', '0 0 24 24', '<path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>'],
            'user' => ['stroke', '0 0 24 24', '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>'],
            'graduation' => ['stroke', '0 0 24 24', '<path d="M22 10v6"/><path d="m2 10 10-5 10 5-10 5z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/>'],
            'award' => ['stroke', '0 0 24 24', '<circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>'],
            'users' => ['stroke', '0 0 24 24', '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
            'download' => ['stroke', '0 0 24 24', '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><path d="M12 15V3"/>'],
            'code' => ['stroke', '0 0 24 24', '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>'],
            'tags' => ['stroke', '0 0 24 24', '<path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/>'],
            'layers' => ['stroke', '0 0 24 24', '<path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/>'],
            'list' => ['stroke', '0 0 24 24', '<path d="m3 17 2 2 4-4"/><path d="m3 7 2 2 4-4"/><path d="M13 6h8"/><path d="M13 12h8"/><path d="M13 18h8"/>'],
            'mail' => ['stroke', '0 0 24 24', '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>'],
            'linkedin' => ['fill', '0 0 24 24', '<path fill="currentColor" d="M4.98 3.5C4.98 4.88 3.88 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1s2.48 1.12 2.48 2.5zM.5 8.5h4V24h-4V8.5zM8.5 8.5h3.8v2.1h.06c.53-1 1.84-2.1 3.78-2.1 4.06 0 4.8 2.67 4.8 6.14V24h-4v-7.7c0-1.84-.03-4.2-2.56-4.2-2.56 0-2.95 2-2.95 4.06V24h-4V8.5z"/>'],
            'github' => ['fill', '0 0 24 24', '<path fill="currentColor" d="M12 2C6.48 2 2 6.58 2 12.26c0 4.52 2.87 8.35 6.84 9.7.5.1.68-.22.68-.49 0-.24-.01-.87-.01-1.71-2.78.62-3.37-1.37-3.37-1.37-.45-1.18-1.11-1.5-1.11-1.5-.91-.64.07-.63.07-.63 1 .07 1.53 1.06 1.53 1.06.9 1.57 2.36 1.12 2.94.86.09-.67.35-1.12.63-1.38-2.22-.26-4.55-1.14-4.55-5.07 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.3.1-2.71 0 0 .84-.27 2.75 1.05A9.35 9.35 0 0 1 12 6.84c.85 0 1.7.12 2.5.34 1.9-1.32 2.74-1.05 2.74-1.05.55 1.41.2 2.45.1 2.71.64.72 1.03 1.63 1.03 2.75 0 3.94-2.34 4.8-4.57 5.06.36.32.68.94.68 1.9 0 1.37-.01 2.48-.01 2.81 0 .27.18.6.69.49A10.04 10.04 0 0 0 22 12.26C22 6.58 17.52 2 12 2z"/>'],
            'whatsapp' => ['fill', '0 0 32 32', '<path fill="currentColor" d="M16.04 3C9.4 3 4 8.33 4 14.9c0 2.3.66 4.45 1.82 6.28L4 29l8.05-1.78a12.2 12.2 0 0 0 3.99.67C22.68 27.9 28 22.56 28 16S22.68 3 16.04 3zm5.4 15.3c-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.79-1.47-1.76-1.64-2.05-.17-.3-.02-.46.13-.6.13-.14.3-.35.44-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.5h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.01-1.04 2.47s1.06 2.86 1.21 3.06c.15.2 2.09 3.2 5.07 4.48.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.75-.72 2-1.41.25-.69.25-1.28.17-1.41-.07-.12-.27-.2-.57-.35z"/>'],
            'id-card' => ['stroke', '0 0 24 24', '<path d="M16 10h2"/><path d="M16 14h2"/><path d="M6.17 15a3 3 0 0 1 5.66 0"/><circle cx="9" cy="11" r="2"/><rect x="2" y="5" width="20" height="14" rx="2"/>'],
            'briefcase' => ['stroke', '0 0 24 24', '<rect width="20" height="14" x="2" y="7" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>'],
            'store' => ['stroke', '0 0 24 24', '<path d="M3 9 6.2 4h11.6L21 9"/><path d="M4 9h16v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V9Z"/><path d="M9 20v-5h6v5"/>'],
            'rocket' => ['stroke', '0 0 24 24', '<path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"/><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/>'],
            'spark' => ['stroke', '0 0 24 24', '<path d="M12 3v4"/><path d="M12 17v4"/><path d="M4.9 4.9l2.9 2.9"/><path d="M16.2 16.2l2.9 2.9"/><path d="M3 12h4"/><path d="M17 12h4"/><path d="M4.9 19.1l2.9-2.9"/><path d="M16.2 7.8l2.9-2.9"/><circle cx="12" cy="12" r="2.2"/>'],
            'wordpress' => ['stroke', '0 0 24 24', '<circle cx="12" cy="12" r="9"/><path d="M6.6 9.2 8.4 16l1.7-4.4L12 16l1.9-4.4L15.6 16l1.8-6.8"/>'],
            'wrench' => ['stroke', '0 0 24 24', '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>'],
            'bolt' => ['stroke', '0 0 24 24', '<path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/>'],
            'search' => ['stroke', '0 0 24 24', '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>'],
            'phone' => ['stroke', '0 0 24 24', '<rect width="14" height="20" x="5" y="2" rx="2"/><path d="M12 18h.01"/>'],
            'pen' => ['stroke', '0 0 24 24', '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>'],
            'languages' => ['stroke', '0 0 24 24', '<path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="m22 22-5-10-5 10"/><path d="M14 18h6"/>'],
            'handshake' => ['stroke', '0 0 24 24', '<path d="m11 17-4 4"/><path d="m14 14 3 3 5-5"/><path d="M8 13 4.5 9.5a2 2 0 0 1 0-3L7 4"/><path d="m14 8 2.5-2.5a2 2 0 0 1 3 0L22 8"/><path d="m2 14 5 5"/><path d="m7 14 3 3 2-2"/>'],
            'pin' => ['stroke', '0 0 24 24', '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>'],
            'facebook' => ['fill', '0 0 24 24', '<path fill="currentColor" d="M14.5 8H13c-.5 0-.8.3-.8.8V11h2.3l-.4 2.6h-1.9V21H10v-7.4H8V11h2V8.6C10 6.5 11.3 5 13.4 5H15l-.5 3z"/>'],
            'instagram' => ['stroke', '0 0 24 24', '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor" stroke="none"/>'],
            'send' => ['stroke', '0 0 24 24', '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>'],
            'arrow-left' => ['stroke', '0 0 24 24', '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>'],
            'arrow-right' => ['stroke', '0 0 24 24', '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>'],
            'x' => ['stroke', '0 0 24 24', '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>'],
            'message' => ['stroke', '0 0 24 24', '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>'],
            'check' => ['stroke', '0 0 24 24', '<path d="M20 6 9 17l-5-5"/>'],
            'loader' => ['stroke', '0 0 24 24', '<path d="M21 12a9 9 0 1 1-6.22-8.56"/>'],
        ];
    }
}
