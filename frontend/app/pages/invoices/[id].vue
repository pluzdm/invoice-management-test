<script setup lang="ts">
import type { Invoice, InvoiceResponse } from '~/types/invoice'
import {
  formatInvoiceAmount,
  formatInvoiceDate,
  formatInvoiceDateTime
} from '~/utils/invoiceFormatters'

const route = useRoute()
const config = useRuntimeConfig()

const { data, status, error, refresh } = await useFetch<InvoiceResponse>(
  `${config.public.apiBase}/invoices/${route.params.id}`,
  {
    server: false,
    key: `invoice-${route.params.id}`
  }
)

const invoice = computed(() => data.value?.data)

function handleInvoiceUpdated(updatedInvoice: Invoice): void {
  data.value = { data: updatedInvoice }
}
</script>

<template>
  <section>
    <NuxtLink
      to="/invoices"
      class="mb-7 inline-flex items-center gap-2 text-sm font-medium text-slate-600 transition hover:text-slate-950 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-slate-950"
    >
      <span aria-hidden="true">←</span>
      Back to invoices
    </NuxtLink>

    <ClientOnly>
      <div
        v-if="status === 'pending'"
        class="animate-pulse"
        aria-label="Loading invoice"
        aria-live="polite"
      >
        <div class="h-9 w-64 rounded bg-slate-200" />
        <div class="mt-8 grid gap-6 lg:grid-cols-3">
          <div class="h-72 rounded-2xl border border-slate-200 bg-white lg:col-span-2" />
          <div class="h-72 rounded-2xl border border-slate-200 bg-white" />
        </div>
      </div>

      <div
        v-else-if="error"
        class="rounded-2xl border border-rose-200 bg-white px-6 py-12 text-center shadow-sm"
        role="alert"
      >
        <h1 class="text-xl font-semibold text-slate-950">
          Invoice not available
        </h1>
        <p class="mt-2 text-sm text-slate-600">
          The invoice may not exist, or the backend may be unavailable.
        </p>
        <button
          type="button"
          class="mt-5 rounded-lg bg-slate-950 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-950"
          @click="refresh"
        >
          Try again
        </button>
      </div>

      <template v-else-if="invoice">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
          <div>
            <p class="mb-2 text-sm font-medium text-sky-700">
              Invoice details
            </p>
            <h1 class="text-3xl font-semibold tracking-tight text-slate-950">
              {{ invoice.number }}
            </h1>
            <p class="mt-2 text-sm text-slate-600">
              Last updated {{ formatInvoiceDateTime(invoice.updated_at) }}
            </p>
          </div>
          <InvoiceStatusBadge :status="invoice.status" />
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-3">
          <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
            <div class="border-b border-slate-100 px-6 py-5">
              <h2 class="font-semibold text-slate-950">
                Supplier and dates
              </h2>
            </div>
            <dl class="grid gap-x-8 gap-y-7 px-6 py-6 sm:grid-cols-2">
              <div>
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-500">
                  Supplier
                </dt>
                <dd class="mt-2 text-sm font-medium text-slate-950">
                  {{ invoice.supplier_name }}
                </dd>
              </div>
              <div>
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-500">
                  Tax ID
                </dt>
                <dd class="mt-2 text-sm text-slate-700">
                  {{ invoice.supplier_tax_id }}
                </dd>
              </div>
              <div>
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-500">
                  Issue date
                </dt>
                <dd class="mt-2 text-sm text-slate-700">
                  {{ formatInvoiceDate(invoice.issue_date) }}
                </dd>
              </div>
              <div>
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-500">
                  Due date
                </dt>
                <dd class="mt-2 text-sm text-slate-700">
                  {{ formatInvoiceDate(invoice.due_date) }}
                </dd>
              </div>
              <div>
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-500">
                  Created
                </dt>
                <dd class="mt-2 text-sm text-slate-700">
                  {{ formatInvoiceDateTime(invoice.created_at) }}
                </dd>
              </div>
              <div>
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-500">
                  Currency
                </dt>
                <dd class="mt-2 text-sm text-slate-700">
                  {{ invoice.currency }}
                </dd>
              </div>
            </dl>
          </div>

          <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-slate-950">
              Amount summary
            </h2>
            <dl class="mt-6 space-y-5">
              <div class="flex items-center justify-between gap-4">
                <dt class="text-sm text-slate-600">
                  Net amount
                </dt>
                <dd class="text-sm font-medium tabular-nums text-slate-950">
                  {{ formatInvoiceAmount(invoice.net_amount, invoice.currency) }}
                </dd>
              </div>
              <div class="flex items-center justify-between gap-4">
                <dt class="text-sm text-slate-600">
                  VAT amount
                </dt>
                <dd class="text-sm font-medium tabular-nums text-slate-950">
                  {{ formatInvoiceAmount(invoice.vat_amount, invoice.currency) }}
                </dd>
              </div>
              <div class="flex items-center justify-between gap-4 border-t border-slate-200 pt-5">
                <dt class="font-semibold text-slate-950">
                  Gross amount
                </dt>
                <dd class="text-lg font-semibold tabular-nums text-slate-950">
                  {{ formatInvoiceAmount(invoice.gross_amount, invoice.currency) }}
                </dd>
              </div>
            </dl>
          </div>
        </div>

        <InvoiceEditForm
          :invoice="invoice"
          @updated="handleInvoiceUpdated"
        />
      </template>

      <template #fallback>
        <div class="animate-pulse" aria-label="Loading invoice">
          <div class="h-9 w-64 rounded bg-slate-200" />
          <div class="mt-8 grid gap-6 lg:grid-cols-3">
            <div class="h-72 rounded-2xl border border-slate-200 bg-white lg:col-span-2" />
            <div class="h-72 rounded-2xl border border-slate-200 bg-white" />
          </div>
        </div>
      </template>
    </ClientOnly>
  </section>
</template>
