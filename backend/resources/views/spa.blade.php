<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $seo['title'] ?? 'Two Sudirman — Private Residences Jakarta CBD' }}</title>

  <meta name="description" content="{{ $seo['description'] ?? '' }}" />
  @if(!empty($seo['keywords']))
  <meta name="keywords" content="{{ $seo['keywords'] }}" />
  @endif
  @if(!empty($seo['author']))
  <meta name="author" content="{{ $seo['author'] }}" />
  @endif
  <meta name="robots" content="{{ $seo['robots'] ?? 'index, follow' }}" />
  <link rel="canonical" href="{{ $seo['canonicalUrl'] ?: url('/') }}" />

  @if(!empty($seo['googleSiteVerification']))
  <meta name="google-site-verification" content="{{ $seo['googleSiteVerification'] }}" />
  @endif

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="{{ $seo['ogType'] ?? 'website' }}" />
  <meta property="og:url" content="{{ $seo['canonicalUrl'] ?: url('/') }}" />
  <meta property="og:title" content="{{ $seo['ogTitle'] ?: ($seo['title'] ?? 'Two Sudirman') }}" />
  <meta property="og:description" content="{{ $seo['ogDescription'] ?: ($seo['description'] ?? '') }}" />
  <meta property="og:image" content="{{ $ogImageFull }}" />

  <!-- Twitter -->
  <meta name="twitter:card" content="{{ $seo['twitterCard'] ?? 'summary_large_image' }}" />
  <meta name="twitter:title" content="{{ $seo['ogTitle'] ?: ($seo['title'] ?? 'Two Sudirman') }}" />
  <meta name="twitter:description" content="{{ $seo['ogDescription'] ?: ($seo['description'] ?? '') }}" />
  <meta name="twitter:image" content="{{ $ogImageFull }}" />

  <link rel="icon" type="image/svg+xml" href="/assets/images/logo-bronze.svg" />
  <link rel="preload" href="/assets/fonts/juana-regular.otf" as="font" type="font/otf" crossorigin />
  <link rel="preload" href="/assets/fonts/Americane-Regular.otf" as="font" type="font/otf" crossorigin />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Structured Data (Schema.org) -->
  <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

  @if(!empty($seo['gtmId']))
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $seo['gtmId'] }}');</script>
  @endif

  @if(!empty($seo['googleAnalyticsId']))
  <!-- Google Analytics 4 -->
  <script async src="https://www.googletagmanager.com/gtag/js?id={{ $seo['googleAnalyticsId'] }}"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '{{ $seo['googleAnalyticsId'] }}');
  </script>
  @endif

  @if(!empty($seo['metaPixelId']))
  <!-- Meta Pixel Code -->
  <script>
    !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
    n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
    document,'script','https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '{{ $seo['metaPixelId'] }}');
    fbq('track', 'PageView');
  </script>
  @endif

  <!-- Hydrate Dynamic CMS Data into React Instantly -->
  <script>
    window.__INITIAL_CMS__ = @json($payload);
  </script>

  @foreach($spaCss as $cssHref)
  <link rel="stylesheet" href="{{ $cssHref }}" />
  @endforeach
</head>
<body>
  @if(!empty($seo['gtmId']))
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $seo['gtmId'] }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  @endif

  <div id="root"></div>

  @forelse($spaJs as $jsSrc)
  <script type="module" src="{{ $jsSrc }}"></script>
  @empty
  <div style="padding:40px;font-family:'Plus Jakarta Sans',sans-serif;text-align:center;">
    <h2>SPA Build Not Synced Yet</h2>
    <p>Run <code>npm run build</code> and copy <code>dist/</code> to <code>backend/public/spa/</code>.</p>
    <p><a href="/admin">Open Executive CMS Admin &rarr;</a></p>
  </div>
  @endforelse
</body>
</html>
