<script setup lang="ts">
import type { InvoiceCollectionResponse } from '~/types/invoice'
import { formatInvoiceAmount, formatInvoiceDate } from '~/utils/invoiceFormatters'

const config = useRuntimeConfig()

const { data, status, error, refresh } = await useFetch<InvoiceCollectionResponse>(
  `${config.public.apiBase}/invoices`,
  {
    server: false,
    key: 'invoices'
  }
)

const invoices = computed(() => data.value?.data ?? [])

function openInvoice(id: number): void {
  navigateTo(`/invoices/${id}`)
}
</script>

<template>
  <section>
    <div class="mb-8">
      <p class="mb-2 text-sm font-medium text-sky-700">
        Overview
      </p>
      <h1 class="text-3xl font-semibold tracking-tight text-slate-950">
        Invoices
      </h1>
      <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
        Review supplier invoices, payment totals and due dates.
      </p>
    </div>

    <ClientOnly>
      <InvoiceListSkeleton v-if="status === 'pending'" />

    <div
      v-else-if="error"
      class="rounded-2xl border border-rose-200 bg-white px-6 py-10 text-center shadow-sm"
      role="alert"
    >
      <h2 class="text-base font-semibold text-slate-950">
        Unable to load invoices
      </h2>
      <p class="mt-2 text-sm text-slate-600">
        Check that the backend is running and try again.
      </p>
      <button
        type="button"
        class="mt-5 rounded-lg bg-slate-950 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-950"
        @click="refresh"
      >
        Try again
      </button>
    </div>

    <div
      v-else-if="invoices.length === 0"
      class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center"
    >
      <h2 class="text-base font-semibold text-slate-950">
        No invoices yet
      </h2>
      <p class="mt-2 text-sm text-slate-600">
        Invoices will appear here after they are created.
      </p>
    </div>

      <template v-else>
      <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:block">
        <table class="w-full border-collapse text-left">
          <thead class="border-b border-slate-200 bg-slate-50/80">
            <tr class="text-xs font-semibold uppercase tracking-wider text-slate-500">
              <th class="px-6 py-4" scope="col">
                Invoice
              </th>
              <th class="px-6 py-4" scope="col">
                Supplier
              </th>
              <th class="px-6 py-4" scope="col">
                Gross amount
              </th>
              <th class="px-6 py-4" scope="col">
                Status
              </th>
              <th class="px-6 py-4" scope="col">
                Due date
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr
              v-for="invoice in invoices"
              :key="invoice.id"
              class="cursor-pointer transition hover:bg-sky-50/60"
              @click="openInvoice(invoice.id)"
            >
              <td class="whitespace-nowrap px-6 py-5 text-sm font-semibold text-slate-950">
                <NuxtLink
                  :to="`/invoices/${invoice.id}`"
                  class="rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-slate-950"
                  @click.stop
                >
                  {{ invoice.number }}
                </NuxtLink>
              </td>
              <td class="px-6 py-5 text-sm text-slate-700">
                {{ invoice.supplier_name }}
              </td>
              <td class="whitespace-nowrap px-6 py-5 text-sm font-medium tabular-nums text-slate-950">
                {{ formatInvoiceAmount(invoice.gross_amount, invoice.currency) }}
              </td>
              <td class="whitespace-nowrap px-6 py-5">
                <InvoiceStatusBadge :status="invoice.status" />
              </td>
              <td class="whitespace-nowrap px-6 py-5 text-sm text-slate-600">
                {{ formatInvoiceDate(invoice.due_date) }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="grid gap-4 md:hidden">
        <NuxtLink
          v-for="invoice in invoices"
          :key="invoice.id"
          :to="`/invoices/${invoice.id}`"
          class="cursor-pointer rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition"
        >
          <div class="flex items-start justify-between gap-4">
            <div>
              <p class="font-semibold text-slate-950">
                {{ invoice.number }}
              </p>
              <p class="mt-1 text-sm text-slate-600">
                {{ invoice.supplier_name }}
              </p>
            </div>
            <InvoiceStatusBadge :status="invoice.status" />
          </div>
          <div class="mt-5 flex items-end justify-between gap-4 border-t border-slate-100 pt-4">
            <div>
              <p class="text-xs font-medium uppercase tracking-wider text-slate-500">
                Due date
              </p>
              <p class="mt-1 text-sm text-slate-700">
                {{ formatInvoiceDate(invoice.due_date) }}
              </p>
            </div>
            <p class="text-base font-semibold tabular-nums text-slate-950">
              {{ formatInvoiceAmount(invoice.gross_amount, invoice.currency) }}
            </p>
          </div>
        </NuxtLink>
      </div>
      </template>

      <template #fallback>
        <InvoiceListSkeleton />
      </template>
    </ClientOnly>
  </section>
</template>
