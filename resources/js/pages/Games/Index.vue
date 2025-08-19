<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, useForm, usePage } from '@inertiajs/vue3'
import { ref } from 'vue'
import type { BreadcrumbItem } from '@/types'

// Get number from backend props
const page = usePage() as any
const answer = page.props.correctNumber

// Form state
const feedback = ref('')
const form = useForm({ guess: '' })

// Check guess
const checkGuess = () => {
  const guess = parseInt(form.guess)
  if (guess === answer) {
    feedback.value = '🎉 Correct!'
  } else {
    feedback.value = '❌ Try again!'
  }
}

// Breadcrumbs
const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Games', href: '/games' },
]
</script>

<template>
  <Head title="Number Guessing Game" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="max-w-md mx-auto mt-10 text-center space-y-4">
      <h1 class="text-2xl font-bold">🎮 Guess the Number (1–10)</h1>
      
      <input
        v-model="form.guess"
        type="number"
        placeholder="Enter your guess"
        class="border p-2 rounded"
        min="1"
        max="10"
      />
      <button @click="checkGuess" class="bg-blue-500 text-white px-4 py-2 rounded">
        Submit
      </button>

      <p class="mt-4 font-semibold">{{ feedback }}</p>
    </div>
  </AppLayout>
</template>
