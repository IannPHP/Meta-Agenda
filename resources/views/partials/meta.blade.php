{{-- Ícone da aba e prévia do link (WhatsApp, Instagram etc.) --}}
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<meta name="theme-color" content="#171a4a">
<meta name="description" content="MetaAgenda: gestão acadêmica de turmas, professores, salas e horários.">
<meta property="og:type" content="website">
<meta property="og:site_name" content="MetaAgenda">
<meta property="og:title" content="MetaAgenda - Gestão Acadêmica">
<meta property="og:description" content="Gestão acadêmica de turmas, professores, salas e horários.">
<meta property="og:url" content="{{ url('/') }}">
<meta property="og:image" content="{{ url('/og.png') }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<link rel="preload" href="{{ asset('fonts/material-symbols-outlined.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/material-symbols-rounded.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('css/icones.css') }}">
<script>
  (function () {
    var ok = function () { document.documentElement.classList.add('icones-ok'); };
    if (!document.fonts || !document.fonts.load) return ok();
    Promise.all([
      document.fonts.load('24px "Material Symbols Outlined"', 'home'),
      document.fonts.load('24px "Material Symbols Rounded"', 'home')
    ]).then(ok, ok);
  })();
</script>
