<x-layout>
    <div class="sm:flex sm:flex-col sm:align-center p-10">
        <div class="self-center p-0.5 flex">
            <h2 class="text-3xl">Our Plans</h2>
        </div>
        <div
            class="mt-12 space-y-3 sm:mt-16 sm:space-y-0 sm:grid sm:grid-cols-3 sm:gap-6 md:max-w-5xl md:mx-auto xl:grid-cols-3">
            @foreach ($pricingPlans as $plan)
                <div class="border border-slate-200 rounded-lg shadow-sm divide-y divide-slate-200">
                    <div class="p-6">
                        <h2 class="text-xl leading-6 font-bold text-slate-900">{{ $plan["name"] }}</h2>
                        <p class="mt-2 text-base text-slate-700 leading-tight">{{ $plan["description"] }}</p>
                        <p class="mt-8">
                            <span class="text-4xl font-bold text-slate-900 tracking-tighter">{{ $plan["price"] }}</span>

                            <span class="text-base font-medium text-slate-500">/mo</span>
                        </p><a href="/plan/{{ $plan['id'] }}"
                            class="mt-8 block w-full bg-slate-900 rounded-md py-2 text-sm font-semibold text-white text-center">Join
                            as a {{ strtolower($plan["name"]) }}</a>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</x-layout>