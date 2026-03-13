<x-layouts::layout title="FullScreen">
    <div class="entry">
        <div
            x-data="FgFullScreen"
            x-bind="slideShowContainer" x-ref="container"
            class="relative w-full aspect-video overflow-hidden bg-gray-500 text-white">
            <div class="w-full h-full flex flex-col items-center justify-center-safe">
                <h1>SlideShow</h1>
            </div>

            <div class="absolute top-0 w-full text-xs font-semibold">
                <div class="flex items-center gap-2 justify-between p-2">
                    <div class="flex items-center gap-2">


                    </div>
                    <div class="flex items-center gap-2">

                        <button type="button" x-bind="buttonFullScreen"
                            class="btn-circle btn-circle-sm" title="Toggle fullscreen"
                            aria-label="Toggle fullscreen">
                            <i class="icon bi-fullscreen"></i>
                        </button>
                    </div>
                </div>
            </div>


        </div>
    </div>
    @push('scripts')
        @vite(['resources/js/fullscreen.js'])
    @endpush
</x-layouts::layout>
