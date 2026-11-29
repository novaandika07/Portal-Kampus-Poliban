<?php
// components/header.php
if (!isset($page_title)) {
    $page_title = "Politeknik Negeri Banjarmasin — Vokasi Unggul & Berdaya Saing";
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>

    <!-- Tailwind CSS CDN with Plugins -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <!-- Tailwind Configuration based on DESIGN.md -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'deep-navy': '#0F172A',
                        'on-deep-navy': '#FFFFFF',
                        'warm-gold': '#D97706',
                        'on-warm-gold': '#0F172A',
                        'pure-white': '#FFFFFF',
                        'soft-gray': '#F8FAFC',
                        'light-primary': '#0F172A',
                        'light-on-primary': '#FFFFFF',
                        'light-primary-container': '#1E293B',
                        'light-on-primary-container': '#F8FAFC',
                        'light-secondary': '#D97706',
                        'light-on-secondary': '#0F172A',
                        'light-secondary-container': '#FFEDE3',
                        'light-on-secondary-container': '#4D2600',
                        'light-surface': '#FFFFFF',
                        'light-surface-low': '#F8FAFC',
                        'light-surface-container': '#EFF1F3',
                        'light-surface-container-high': '#E0E3E5',
                        'light-on-surface': '#0F172A',
                        'light-on-surface-variant': '#45464D',
                        'light-outline': '#64748B',
                        'light-outline-variant': '#CBD5E1',
                        'light-error': '#BA1A1A',
                        'light-on-error': '#FFFFFF',
                    },
                    borderRadius: {
                        'sm': '6px',
                        'DEFAULT': '12px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '24px',
                        'full': '9999px',
                    },
                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '16px',
                        'gutter-lg': '24px',
                        'gutter-xl': '32px',
                        'section-md': '64px',
                        'section-lg': '80px',
                        'page-margin': '32px',
                    },
                    fontFamily: {
                        'display': ['"Plus Jakarta Sans"', 'sans-serif'],
                        'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
                        'title': ['"Plus Jakarta Sans"', 'sans-serif'],
                        'body': ['"Inter"', 'sans-serif'],
                        'label': ['"Inter"', 'sans-serif'],
                    },
                    fontSize: {
                        'display-lg': ['52px', { lineHeight: '60px', letterSpacing: '-1px', fontWeight: '800' }],
                        'display-lg-mobile': ['32px', { lineHeight: '40px', letterSpacing: '-0.5px', fontWeight: '800' }],
                        'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.5px', fontWeight: '700' }],
                        'headline-lg-mobile': ['28px', { lineHeight: '36px', letterSpacing: '-0.25px', fontWeight: '700' }],
                        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '-0.25px', fontWeight: '700' }],
                        'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
                        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
                        'body-lg': ['18px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '400' }],
                        'body-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
                        'body-sm': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
                        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
                        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.4px', fontWeight: '600' }],
                    },
                    transitionDuration: {
                        'state-change': '150ms',
                        'surface-enter': '250ms',
                    },
                    transitionTimingFunction: {
                        'state-change': 'ease-out',
                        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
                    },
                },
            },
        };
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    <style>
        .material-symbols-outlined {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            vertical-align: middle;
        }
    </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased flex flex-col min-h-screen">
