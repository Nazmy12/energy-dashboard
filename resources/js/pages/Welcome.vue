<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
  <Head title="Welcome">
    <link rel="preconnect" href="https://rsms.me/" />
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
  </Head>
  

  <div class="min-h-screen bg-[url('/images/bg_wave3.svg')] bg-no-repeat bg-top bg-cover dark:bg-[#0a0a0a]">
    <div class="flex min-h-screen flex-col items-center p-6 text-[#1b1b18] lg:justify-center lg:p-8 dark:bg-[#0a0a0a]">
      <header class=" flex items- gap-2 w-full  ">
        <AppLogoIcon class="text-black dark:text-white"/>
        <span class=" text-base font-semibold text-black dark:text-white">Energy Consumption</span>
      </header>

      <div class="flex w-full items-center justify-center opacity-100 transition-opacity duration-750 lg:grow">
        <main class="flex w-full max-w-[335px] flex-col-reverse overflow-hidden rounded-lg lg:max-w-4xl lg:flex-row">
          
          <!-- Left: Welcome Content -->
          <div
            class="flex-1 rounded-br-lg rounded-bl-lg bg-white p-6 pb-12 text-[13px] leading-[20px] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] 
                   lg:rounded-tl-lg lg:rounded-br-none lg:p-20 dark:bg-[#161615] dark:text-[#EDEDEC] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
            <h1 class="mb-1 font-medium">Let's get started</h1>
            <p class="mb-2 text-[#706f6c] dark:text-[#A1A09A]">
              Track, monitor, and reduce your energy usage with <br />
              real-time analytics and smart insights.
            </p>

            <!-- Features List -->
            <ul class="mb-4 flex flex-col lg:mb-6 space-y-2 text-sm text-gray-700 dark:text-zinc-400">
              <li class="flex items-center gap-2">
                <span class="w-2 h-2 bg-green-500 rounded-full"></span> Real-time usage data
              </li>
              <li class="flex items-center gap-2">
                <span class="w-2 h-2 bg-blue-500 rounded-full"></span> Green energy tracking
              </li>
              <li class="flex items-center gap-2">
                <span class="w-2 h-2 bg-yellow-400 rounded-full"></span> Cost-saving tips
              </li>
              <li class="flex items-center gap-2">
                <span class="w-2 h-2 bg-gray-400 rounded-full"></span> Carbon footprint insights
              </li>
            </ul>

            <!-- Auth Buttons -->
            <nav class="flex gap-4 mt-6">
              <Link v-if="$page.props.auth.user" :href="route('dashboard')"
                class="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-sm leading-normal text-[#1b1b18] 
                       hover:border-[#1915014a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:border-[#62605b]">
                Dashboard
              </Link>
              <template v-else>
                <Link :href="route('login')"
                  class="px-4 py-2 bg-green-600 text-white rounded-md shadow hover:bg-green-700">
                  Log in
                </Link>
                <Link :href="route('register')"
                  class="px-4 py-2 border border-green-600 text-green-600 rounded-md hover:bg-green-50 dark:hover:bg-zinc-800">
                  Register
                </Link>
              </template>
            </nav>
          </div>

          <!-- Right: Energy Illustration -->
          <div
            class="relative -mb-px aspect-[335/376] w-full shrink-0 overflow-hidden rounded-t-lg bg-[#fff2f2] 
                   lg:mb-0 lg:-ml-px lg:aspect-auto lg:w-[438px] lg:rounded-t-none lg:rounded-r-lg dark:bg-[#1D0002]">
            <img
              src="https://i.pinimg.com/736x/01/6d/bb/016dbb728d60b5c710d04ead9a2ca1dd.jpg"
              alt="Energy Graphic"
              class="w-full h-full object-cover" />
            <div
              class="absolute inset-0 rounded-t-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] 
                     lg:overflow-hidden lg:rounded-t-none lg:rounded-r-lg dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
            </div>
          </div>
        </main>
      </div>

      <div class="hidden h-[56px] lg:block"></div>
    </div>
  </div>
</template>
