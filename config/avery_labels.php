<?php

/**
 * Avery label sheet definitions (US Letter).
 * Add new templates here; register in AveryTemplateManager.
 *
 * Typography validated against worst-case strings (widest glyph "M"):
 *   Title:    20 × M  —  MMMMMMMMMMMMMMMMMMMM
 *   Subtitle: 40 × M  —  (20 M per line × 2 lines)
 */
return [
    'avery5160' => [
        'id'          => 'avery5160',
        'name'        => 'Avery 5160',
        'description' => 'Address labels — 3×10 grid (30 per sheet)',
        'columns'     => 3,
        'rows'        => 10,
        'labels_per_sheet' => 30,
        'paper'       => 'letter', // 8.5in × 11in
        'label_width'  => 2.625,
        'label_height' => 1.0,
        'margin_top'    => 0.5,
        'margin_bottom' => 0.5,
        'margin_left'   => 0.2075,
        'margin_right'  => 0.1875,
        'horizontal_pitch' => 2.75,  // label width + 0.125in gutter
        'vertical_pitch'   => 1.0,
        'qr_size'       => 130,
        'qr_size_pdf'   => 260,
        'qr_display_in' => 0.90,
        'logo_display_in' => 0.88,
        'layout'        => 'standard', // QR left | text center | logo right
        'pdf_qr_text_gap_pt' => 2,
        'columns_in' => [
            'qr'   => 0.98,
            'logo' => 0.30,
        ],
        'typography' => [
            'part_number_pt' => 12.5,
            'title_pt'       => 8.2,
            'subtitle_pt'    => 6,
            'category_pt'    => 5.0,
        ],
        'typography_pdf' => [
            'part_number_pt' => 12.0,
            'title_pt'       => 8.0,
            'category_pt'    => 4.8,
        ],
        'worst_case' => [
            'title'    => 'MMMMMMMMMMMMMMMMMMMM',
            'subtitle' => 'MMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMM',
        ],
        'show_fields'   => [
            'part_number' => true,
            'name'        => true,
            'description' => false,
            'category'    => true,
        ],
        'view'          => 'sticker2.templates.avery5160',
        'pdf_view'      => 'sticker2.pdf.sheet',
    ],

    'avery5167' => [
        'id'          => 'avery5167',
        'name'        => 'Avery 5167',
        'description' => 'Return address labels — 4×20 grid (80 per sheet)',
        'columns'     => 4,
        'rows'        => 20,
        'labels_per_sheet' => 80,
        'paper'       => 'letter',
        'label_width'  => 1.75,
        'label_height' => 0.5,
        'margin_top'    => 0.5,
        'margin_bottom' => 0.5,
        'margin_left'   => 0.30125,
        'margin_right'  => 0.28125,
        'horizontal_pitch' => 2.0625,
        'vertical_pitch'   => 0.5,
        'qr_size'       => 92,
        'qr_size_pdf'   => 184,
        'qr_display_in' => 0.45,
        'logo_display_in' => 0.44,
        'layout'        => 'compact',
        'pdf_qr_text_gap_pt' => 2,
        'columns_in' => [
            'qr'   => 0.51,
            'logo' => 0.20,
        ],
        'typography' => [
            'part_number_pt' => 6.8,
            'title_pt'       => 4.6,
            'subtitle_pt'    => 3.75,
            'category_pt'    => 3.35,
        ],
        'typography_pdf' => [
            'part_number_pt' => 6.6,
            'title_pt'       => 4.4,
            'category_pt'    => 3.2,
        ],
        'worst_case' => [
            'title'    => 'MMMMMMMMMMMMMMMM',
            'subtitle' => 'MMMMMMMMMMMMMMMMMMMMMMMMMMMMMM',
        ],
        'show_fields'   => [
            'part_number' => true,
            'name'        => true,
            'description' => false,
            'category'    => true,
        ],
        'view'          => 'sticker2.templates.avery5167',
        'pdf_view'      => 'sticker2.pdf.sheet',
    ],
];
