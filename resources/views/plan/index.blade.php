<x-layout>
    <div class="container mx-auto px-4">
        <div
            class="max-w-lg mx-auto rounded-lg overflow-hidden lg:max-w-none lg:flex my-10 shadow-teal border-4 border-teal-400">
            <div class="bg-white px-6 py-8 lg:shrink lg:p-12 flex-1">
                <h3 class="text-2xl text-left leading-8 font-extrabold text-gray-900 sm:text-3xl sm:leading-9 ">
                    {{ $plan['name'] }} Subscription
                </h3>
                <p class="mt-6 text-left font-ttnorms leading-8 text-gray-500 text-lg ">The Team
                    {{ $plan['description'] }}
                </p>
                <div class="mt-8">
                    <div class="flex items-center">
                        <h4
                            class="lg:shrink pr-4 bg-white text-sm leading-5 tracking-wider font-semibold uppercase text-teal-600 ">
                            What's included
                        </h4>
                        <div class="flex-1 border-t-2 border-gray-200 "></div>
                    </div>
                    <ul class="pl-0 mt-8 lg:grid lg:grid-cols-2 lg:gap-x-8 lg:gap-y-5 space-y-5 lg:space-y-0">
                        @foreach ($plan["features"] as $feature)
                        <li class="flex items-start lg:col-span-1">
                            <div class="lg:shrink"><svg class="h-5 w-5 text-teal-400 " fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd">
                                    </path>
                                </svg>
                            </div>
                            <p class="ml-3 text-lg leading-5 text-gray-700 font-ttnorms text-left ">
                                {{ $feature }}
                            </p>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="py-8 px-6 text-center bg-gray-50 lg:lg:shrink lg:flex lg:flex-col lg:justify-center lg:p-12 ">
                <p class="text-xl leading-6 font-medium text-gray-900 lg:max-w-xs lg:mx-auto mb-0 lg:mb-6 ">
                    A single
                    payment for your entire team
                </p>
                <div
                    class="my-10 lg:my-6 flex items-baseline justify-center text-5xl leading-none font-extrabold text-gray-900 ">
                    <span class="font-brown">{{ $plan['price'] }}</span><span
                        class="text-xl leading-7 font-medium text-gray-500 font-ttnorms">/month</span>
                </div>
                <div class="lg:mt-6">
                    <div class="rounded-md shadow">
                        <a href="#"
                            class="flex items-center justify-center px-5 py-3 leading-6 font-medium rounded-md focus:outline-none focus:ring transition duration-200 ease-in-out shadow-teal border-2 border-teal-400 bg-white hover:bg-teal-400 hover:shadow-teal-hover text-teal-400 hover:text-white text-lg relative z-20 ">
                            Start your 7-day trial
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>