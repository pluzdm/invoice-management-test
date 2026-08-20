<template>
  <div
    class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
    aria-label="Loading invoices"
    aria-live="polite"
  >
    <div
      v-for="index in 5"
      :key="index"
      class="grid animate-pulse grid-cols-5 gap-6 border-b border-slate-100 px-6 py-5 last:border-b-0"
    >
      <div class="h-4 rounded bg-slate-200" />
      <div class="h-4 rounded bg-slate-200" />
      <div class="h-4 rounded bg-slate-200" />
      <div class="h-4 rounded bg-slate-200" />
      <div class="h-4 rounded bg-slate-200" />
    </div>
  </div>
</template>
