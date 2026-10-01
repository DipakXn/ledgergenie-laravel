{{--
    Homepage first-paint CSS. Values match the compiled Tailwind stylesheet so the
    full app CSS can load without blocking and without shifting the header or hero.
--}}
<style>
@font-face{font-family:Inter;font-style:normal;font-weight:100 900;font-display:swap;src:url("{{ asset('fonts/inter/InterVariable-latin.woff2') }}") format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:"Inter Fallback";src:local("Arial");size-adjust:107.64%;ascent-override:90.49%;descent-override:22.56%;line-gap-override:0%}
*,*::before,*::after{box-sizing:border-box}
html{line-height:1.5;-webkit-text-size-adjust:100%}
body{margin:0;min-height:100vh;display:flex;flex-direction:column;background:#fff;color:#111827;font-family:Inter,"Inter Fallback",ui-sans-serif,system-ui,-apple-system,sans-serif;line-height:1.6;-webkit-font-smoothing:antialiased}
h1,p{margin:0}
img{max-width:100%;height:auto;display:block}
#site-hero .hero-shot > .relative{display:block;width:100%;aspect-ratio:1280/637}
#site-hero .hero-shot picture{position:absolute;inset:0;display:block;width:100%;height:100%;margin:0}
#site-hero .hero-shot picture img{position:absolute;inset:0;width:100%;height:100%;max-width:none;object-fit:contain}
button{font-family:inherit;margin:0}
[x-cloak]{display:none!important}
.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip-path:inset(50%);white-space:nowrap;border-width:0}
.lg-navy-gradient{background-color:#355bbc;background-image:linear-gradient(#355bbc,#3459ba)}
.pointer-events-none{pointer-events:none}
.absolute{position:absolute}
.fixed{position:fixed}
.relative{position:relative}
.inset-0{inset:0}
.top-0{top:0}
.left-0{left:0}
.right-0{right:0}
.bottom-0{bottom:0}
.z-10{z-index:10}
.z-20{z-index:20}
.z-40{z-index:40}
.overflow-hidden{overflow:hidden}
.mx-auto{margin-inline:auto}
.mt-1{margin-top:.25rem}
.mt-5{margin-top:1.25rem}
.-mb-28{margin-bottom:-7rem}
.mb-3{margin-bottom:.75rem}
.mb-4{margin-bottom:1rem}
.mb-5{margin-bottom:1.25rem}
.block{display:block}
.flex{display:flex}
.inline-flex{display:inline-flex}
.hidden{display:none}
.flex-col{flex-direction:column}
.flex-shrink-0,.shrink-0{flex-shrink:0}
.items-center{align-items:center}
.justify-center{justify-content:center}
.justify-between{justify-content:space-between}
.gap-2{gap:.5rem}
.gap-2\.5{gap:.625rem}
.gap-3{gap:.75rem}
.w-6{width:1.5rem}
.h-6{height:1.5rem}
.h-10{height:2.5rem}
.h-16{height:4rem}
.h-44{height:11rem}
.h-7{height:1.75rem}
.h-9{height:2.25rem}
.h-14{height:3.5rem}
.h-28{height:7rem}
.h-\[550px\]{height:550px}
.w-7{width:1.75rem}
.w-9{width:2.25rem}
.w-14{width:3.5rem}
.w-16{width:4rem}
.w-40{width:10rem}
.w-\[550px\]{width:550px}
.top-6{top:1.5rem}
.top-36{top:9rem}
.top-48{top:12rem}
.top-\[18\%\]{top:18%}
.top-\[36\%\]{top:36%}
.right-8{right:2rem}
.right-10{right:2.5rem}
.right-\[7\%\]{right:7%}
.right-\[12\%\]{right:12%}
.right-\[20\%\]{right:20%}
.bottom-\[30\%\]{bottom:30%}
.-left-20{left:-5rem}
.-right-20{right:-5rem}
.left-10{left:2.5rem}
.opacity-50{opacity:.5}
.opacity-55{opacity:.55}
.rotate-\[28deg\]{transform:rotate(28deg)}
.home-hero-cube{position:absolute}
.w-44{width:11rem}
.w-auto{width:auto}
.w-full{width:100%}
.min-w-\[150px\]{min-width:150px}
.max-w-2xl{max-width:42rem}
.max-w-4xl{max-width:56rem}
.max-w-5xl{max-width:64rem}
.max-w-7xl{max-width:80rem}
.border{border-width:1px;border-style:solid}
.border-2{border-width:2px;border-style:solid}
.border-b{border-bottom-width:1px;border-bottom-style:solid}
.border-transparent{border-color:transparent}
.border-white{border-color:#fff}
.border-white\/20{border-color:#fff3}
.rounded-lg{border-radius:.75rem}
.rounded-full{border-radius:9999px}
.rounded-\[0\.625rem\]{border-radius:.625rem}
.bg-transparent{background-color:transparent}
.bg-white\/10{background-color:#ffffff1a}
.bg-\[\#4caf50\]{background-color:#4caf50}
.object-contain{object-fit:contain}
.p-2{padding:.5rem}
.px-4{padding-inline:1rem}
.px-4\.5{padding-inline:1.125rem}
.px-9{padding-inline:2.25rem}
.py-2\.5{padding-block:.625rem}
.py-4{padding-block:1rem}
.pt-6{padding-top:1.5rem}
.pb-4{padding-bottom:1rem}
.text-center{text-align:center}
.text-xs{font-size:.75rem;line-height:1rem}
.text-base{font-size:1rem;line-height:1.5}
.text-3xl{font-size:1.875rem;line-height:1.2}
.font-normal{font-weight:400}
.font-semibold{font-weight:600}
.font-bold{font-weight:700}
.font-black{font-weight:900}
.leading-snug{line-height:1.375}
.leading-\[1\.12\]{line-height:1.12}
.tracking-tight{letter-spacing:-.025em}
.whitespace-nowrap{white-space:nowrap}
.text-white{color:#fff}
.text-white\/75{color:#ffffffbf}
.text-white\/90{color:#ffffffe6}
.text-white\/95{color:#fffffff2}
.text-\[\#4caf50\]{color:#4caf50}
.brightness-0{--tw-brightness:brightness(0%)}
.invert{--tw-invert:invert(100%)}
.brightness-0,.invert{filter:var(--tw-brightness,) var(--tw-invert,)}
.btn{cursor:pointer;white-space:nowrap;border-style:solid;border-width:2px;border-radius:.625rem;justify-content:center;align-items:center;gap:.5rem;font-weight:600;text-decoration:none}
.hero-shot{display:none;position:relative;z-index:20;margin-inline:auto}
@media (min-width:40rem){
.hero-shot{display:block;max-width:64rem;margin-top:1.25rem;margin-bottom:-9rem}
.sm\:block{display:block}
.sm\:h-12{height:3rem}
.sm\:w-52{width:13rem}
.sm\:w-auto{width:auto}
.sm\:min-w-\[180px\]{min-width:180px}
.sm\:flex-row{flex-direction:row}
.sm\:px-6{padding-inline:1.5rem}
.sm\:pt-8{padding-top:2rem}
.sm\:pb-6{padding-bottom:1.5rem}
.sm\:-mb-36{margin-bottom:-9rem}
.sm\:text-sm{font-size:.875rem;line-height:1.25rem}
.sm\:text-lg{font-size:1.125rem;line-height:var(--tw-leading,1.555)}
.sm\:text-4xl{font-size:2.25rem;line-height:var(--tw-leading,1.111)}
}
@media (min-width:64rem){
.hero-shot{max-width:72rem;margin-top:1.5rem;margin-bottom:-11rem}
.lg\:block{display:block}
.lg\:flex{display:flex}
.lg\:hidden{display:none}
.lg\:h-14{height:3.5rem}
.lg\:h-20{height:5rem}
.lg\:w-60{width:15rem}
.lg\:min-w-\[200px\]{min-width:200px}
.lg\:px-8{padding-inline:2rem}
.lg\:pt-6{padding-top:1.5rem}
.lg\:pb-4{padding-bottom:1rem}
.lg\:mb-4{margin-bottom:1rem}
.lg\:mb-5{margin-bottom:1.25rem}
.lg\:mb-6{margin-bottom:1.5rem}
.lg\:mt-6{margin-top:1.5rem}
.lg\:-mb-44{margin-bottom:-11rem}
.lg\:max-w-6xl{max-width:72rem}
.lg\:left-14{left:3.5rem}
.lg\:right-14{right:3.5rem}
.lg\:gap-4{gap:1rem}
.lg\:text-lg{font-size:1.125rem;line-height:var(--tw-leading,1.555)}
.lg\:text-\[2\.75rem\]{font-size:2.75rem;line-height:var(--tw-leading,1.2)}
}
@media (min-width:80rem){
.xl\:block{display:block}
.xl\:text-xl{font-size:1.25rem;line-height:var(--tw-leading,1.4)}
.xl\:text-5xl{font-size:3rem;line-height:var(--tw-leading,1)}
}
#site-hero h1{line-height:1.12}
#site-hero .border-t{padding-top:.75rem;padding-bottom:.25rem}
#site-hero .border-t svg{width:1rem;height:1rem}
#site-hero .border-t .rounded-xl{padding:.5rem .875rem}
.site-header .nav-link{appearance:none;background:transparent;border:0;position:relative;font-weight:500;color:#ffffffeb;text-decoration:none;padding:.5rem 1.25rem;font-size:1rem;line-height:1.5;cursor:pointer}
.site-header .btn{appearance:none;background:#ffffff1a;color:#fff;border-color:#ffffff59;box-shadow:none;font-size:.875rem;line-height:1.25rem;padding:.5rem 1rem}
.site-header:not(.site-header--solid) .site-logo{filter:brightness(0) invert(1)}
.-top-6{top:-1.5rem}
.-left-8{left:-2rem}
.top-12{top:3rem}
.-right-8{right:-2rem}
.z-30{z-index:30}
.w-8{width:2rem}
.h-8{height:2rem}
.opacity-10{opacity:.1}
.-rotate-6{transform:rotate(-6deg)}
.rotate-6{transform:rotate(6deg)}
.rotate-\[22deg\]{transform:rotate(22deg)}
.-rotate-\[16deg\]{transform:rotate(-16deg)}
#site-hero .bg-white\/90,#site-hero .hero-shot .bg-white\/95{border-radius:1rem;border-style:solid;border-width:1px}
#site-hero .bg-white\/90{background-color:#ffffffe6;border-color:#e2e8f0b3;box-shadow:0 10px 15px -3px rgb(0 0 0 / .1),0 4px 6px -4px rgb(0 0 0 / .1)}
#site-hero .hero-shot .bg-white\/95{background-color:#fffffff2;border-color:#e2e8f0e6;padding:1rem;box-shadow:0 20px 25px -5px rgb(0 0 0 / .1),0 8px 10px -6px rgb(0 0 0 / .1)}
#site-hero .hero-shot .gap-3\.5{gap:.875rem}
#site-hero .text-\[\#2e2e80\]{color:#2e2e80}
#site-hero .hero-shot .text-slate-900{color:#0f172a}
#site-hero .hero-shot .text-slate-500{color:#64748b}
#site-hero .hero-shot .text-emerald-600{color:#059669}
#site-hero .hero-shot .text-\[11px\]{font-size:11px;line-height:1.25}
</style>
