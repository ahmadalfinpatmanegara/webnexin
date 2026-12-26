@if($settings->show_process && $processSteps->isNotEmpty())
<section id="proses" class="bg-white py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-secondary">{{ $settings->process_title }}</h2>
        @if($settings->process_subtitle)<p class="mt-3 text-slate-600">{{ $settings->process_subtitle }}</p>@endif
        <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach($processSteps as $step)<article class="rounded-2xl border border-slate-200 bg-slate-50 p-6"><span class="inline-flex rounded-full bg-primary/10 px-3 py-1 font-bold text-primary">{{ $step->step_number }}</span><h3 class="mt-5 font-bold text-secondary">{{ $step->title }}</h3><p class="mt-2 text-sm leading-6 text-slate-600">{{ $step->description }}</p></article>@endforeach
        </div>
    </div>
</section>
@endif
