{{-- Shared touch / small-screen adaptation for all CompresslyPro tools. Wrap a tool in .cp-tool. --}}
<style>
    .cp-tabs { scrollbar-width: none; scroll-snap-type: x proximity; -webkit-overflow-scrolling: touch; }
    .cp-tabs::-webkit-scrollbar { display: none; }
    .cp-tabs > * { scroll-snap-align: center; }
    @media (pointer: coarse), (max-width: 639px) {
        .cp-tool button, .cp-tool [role=tab], .cp-tool [role=radio] { min-height: 40px; }
        .cp-tool .cp-icon-btn { min-width: 44px; min-height: 44px; display: inline-flex; align-items: center; justify-content: center; }
        .cp-tool input[type=number], .cp-tool input[type=text], .cp-tool input[type=url], .cp-tool select { min-height: 44px; font-size: 16px; } /* 16px stops iOS zoom-on-focus */
        .cp-tool input[type=checkbox] { width: 20px; height: 20px; }
        .cp-range { height: 10px; touch-action: pan-y; }
        .cp-range::-webkit-slider-thumb { width: 30px; height: 30px; }
        .cp-range::-moz-range-thumb { width: 26px; height: 26px; }
    }
</style>
