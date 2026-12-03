<?php

namespace CeplokUi\DesignKit\Enums;

/**
 * Bentuk tampilan Table of Contents: `auto` (daftar mulai 1024px, tombol +
 * Drawer di bawahnya), `list` (selalu daftar), `drawer` (selalu tombol +
 * Drawer), atau `collapsible` (tombol + daftar inline yang dapat dibuka).
 */
enum TableOfContentsLayout: string
{
    case Auto = 'auto';
    case List = 'list';
    case Drawer = 'drawer';
    case Collapsible = 'collapsible';
}
