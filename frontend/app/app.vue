<template>
  <div class="min-h-screen bg-slate-50 text-slate-950">
    <NuxtRouteAnnouncer />

    <header class="border-b border-slate-200 bg-white">
      <div class="mx-auto flex max-w-7xl items-center px-4 py-5 sm:px-6 lg:px-8">
        <NuxtLink
          to="/invoices"
          class="text-lg font-semibold tracking-tight text-slate-950"
        >
          Invoice Management
        </NuxtLink>
      </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
      <NuxtPage />
    </main>
  </div>
</template>
