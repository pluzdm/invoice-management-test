<script setup lang="ts">
import { toTypedSchema } from '@vee-validate/zod'
import { useForm } from 'vee-validate'
import { z } from 'zod'
import type { Invoice, InvoiceResponse } from '~/types/invoice'
import { formatInvoiceAmount } from '~/utils/invoiceFormatters'

const props = defineProps<{
  invoice: Invoice
}>()

const emit = defineEmits<{
  updated: [invoice: Invoice]
}>()

const config = useRuntimeConfig()
const moneyPattern = /^\d+(?:\.\d{1,2})?$/

const moneySchema = z.coerce.string()
  .trim()
  .min(1, 'This field is required.')
  .regex(moneyPattern, 'Enter an amount with up to 2 decimal places.')

const validationSchema = toTypedSchema(z.object({
  net_amount: moneySchema.refine(value => Number(value) > 0, {
    message: 'Net amount must be greater than 0.'
  }),
  vat_amount: moneySchema.refine(value => Number(value) >= 0, {
    message: 'VAT amount cannot be negative.'
  }),
  due_date: z
    .string()
    .min(1, 'Due date is required.')
    .regex(/^\d{4}-\d{2}-\d{2}$/, 'Enter a valid due date.')
    .refine(value => value >= props.invoice.issue_date, {
      message: 'Due date must be on or after the issue date.'
    })
}))

function initialValues() {
  return {
    net_amount: props.invoice.net_amount,
    vat_amount: props.invoice.vat_amount,
    due_date: props.invoice.due_date
  }
}

const {
  defineField,
  errors,
  handleSubmit,
  isSubmitting,
  meta,
  resetForm,
  setFieldError
} = useForm({
  validationSchema,
  initialValues: initialValues()
})

const [netAmount, netAmountAttrs] = defineField('net_amount')
const [vatAmount, vatAmountAttrs] = defineField('vat_amount')
const [dueDate, dueDateAttrs] = defineField('due_date')

const apiError = ref<string | null>(null)
const isSaved = ref(false)
const isLocked = computed(() => props.invoice.status !== 'pending')

function toCents(value: string | number): bigint | null {
  const normalizedValue = String(value)
  const match = normalizedValue.match(moneyPattern)

  if (match === null) {
    return null
  }

  const whole = BigInt(match[0].split('.')[0])
  const fraction = (match[0].split('.')[1] ?? '').padEnd(2, '0')

  return whole * 100n + BigInt(fraction)
}

function addAmounts(net: string | number, vat: string | number): string | null {
  const netCents = toCents(net)
  const vatCents = toCents(vat)

  if (netCents === null || vatCents === null) {
    return null
  }

  const total = netCents + vatCents

  return `${total / 100n}.${(total % 100n).toString().padStart(2, '0')}`
}

const grossAmount = computed(() => addAmounts(netAmount.value, vatAmount.value))
const formattedGrossAmount = computed(() => grossAmount.value
  ? formatInvoiceAmount(grossAmount.value, props.invoice.currency)
  : '—')

watch([netAmount, vatAmount, dueDate], () => {
  apiError.value = null
  isSaved.value = false
})

watch(() => props.invoice.updated_at, () => {
  resetForm({ values: initialValues() })
})

function resetChanges(): void {
  resetForm({ values: initialValues() })
  apiError.value = null
  isSaved.value = false
}

const submitForm = handleSubmit(async (values) => {
  const calculatedGrossAmount = addAmounts(values.net_amount, values.vat_amount)

  if (calculatedGrossAmount === null) {
    return
  }

  apiError.value = null
  isSaved.value = false

  try {
    const response = await $fetch<InvoiceResponse>(
      `${config.public.apiBase}/invoices/${props.invoice.id}`,
      {
        method: 'PUT',
        body: {
          net_amount: values.net_amount,
          vat_amount: values.vat_amount,
          gross_amount: calculatedGrossAmount,
          due_date: values.due_date
        }
      }
    )

    emit('updated', response.data)
    resetForm({ values: {
      net_amount: response.data.net_amount,
      vat_amount: response.data.vat_amount,
      due_date: response.data.due_date
    } })
    await nextTick()
    isSaved.value = true
  } catch (error: unknown) {
    const response = error as {
      data?: {
        message?: string
        errors?: Record<string, string[]>
      }
    }

    const validationErrors = response.data?.errors

    if (validationErrors) {
      if (validationErrors.net_amount?.[0]) {
        setFieldError('net_amount', validationErrors.net_amount[0])
      }

      if (validationErrors.vat_amount?.[0]) {
        setFieldError('vat_amount', validationErrors.vat_amount[0])
      }

      if (validationErrors.due_date?.[0]) {
        setFieldError('due_date', validationErrors.due_date[0])
      }
    }

    apiError.value = response.data?.message ?? 'Unable to save the invoice.'
  }
})
</script>

<template>
  <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-100 px-6 py-5">
      <h2 class="font-semibold text-slate-950">
        Edit invoice
      </h2>
      <p class="mt-1 text-sm text-slate-600">
        Update the financial amounts and due date.
      </p>
    </div>

    <form class="px-6 py-6" novalidate @submit="submitForm">
      <div
        v-if="isLocked"
        class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800"
        role="status"
      >
        Only pending invoices can be edited.
      </div>

      <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
        <div>
          <label for="net-amount" class="block text-sm font-medium text-slate-700">
            Net amount
          </label>
          <div class="relative mt-2">
            <input
              id="net-amount"
              v-model="netAmount"
              v-bind="netAmountAttrs"
              type="number"
              min="0.01"
              step="0.01"
              inputmode="decimal"
              :disabled="isLocked || isSubmitting"
              :aria-invalid="Boolean(errors.net_amount)"
              aria-describedby="net-amount-error"
              class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 pr-14 text-sm text-slate-950 shadow-sm outline-none transition focus:border-sky-600 focus:ring-2 focus:ring-sky-600/20 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500"
            >
            <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-xs font-medium text-slate-500">
              {{ invoice.currency }}
            </span>
          </div>
          <p id="net-amount-error" class="mt-1.5 min-h-5 text-xs text-rose-600">
            {{ errors.net_amount }}
          </p>
        </div>

        <div>
          <label for="vat-amount" class="block text-sm font-medium text-slate-700">
            VAT amount
          </label>
          <div class="relative mt-2">
            <input
              id="vat-amount"
              v-model="vatAmount"
              v-bind="vatAmountAttrs"
              type="number"
              min="0"
              step="0.01"
              inputmode="decimal"
              :disabled="isLocked || isSubmitting"
              :aria-invalid="Boolean(errors.vat_amount)"
              aria-describedby="vat-amount-error"
              class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 pr-14 text-sm text-slate-950 shadow-sm outline-none transition focus:border-sky-600 focus:ring-2 focus:ring-sky-600/20 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500"
            >
            <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-xs font-medium text-slate-500">
              {{ invoice.currency }}
            </span>
          </div>
          <p id="vat-amount-error" class="mt-1.5 min-h-5 text-xs text-rose-600">
            {{ errors.vat_amount }}
          </p>
        </div>

        <div>
          <span class="block text-sm font-medium text-slate-700">
            Gross amount
          </span>
          <output
            for="net-amount vat-amount"
            class="mt-2 flex min-h-10.5 items-center rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-semibold tabular-nums text-slate-950"
          >
            {{ formattedGrossAmount }}
          </output>
          <p class="mt-1.5 min-h-5 text-xs text-slate-500">
            Calculated automatically
          </p>
        </div>

        <div>
          <label for="due-date" class="block text-sm font-medium text-slate-700">
            Due date
          </label>
          <input
            id="due-date"
            v-model="dueDate"
            v-bind="dueDateAttrs"
            type="date"
            :min="invoice.issue_date"
            :disabled="isLocked || isSubmitting"
            :aria-invalid="Boolean(errors.due_date)"
            aria-describedby="due-date-error"
            class="mt-2 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-950 shadow-sm outline-none transition focus:border-sky-600 focus:ring-2 focus:ring-sky-600/20 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500"
          >
          <p id="due-date-error" class="mt-1.5 min-h-5 text-xs text-rose-600">
            {{ errors.due_date }}
          </p>
        </div>
      </div>

      <div class="mt-3 flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
        <div aria-live="polite">
          <p v-if="apiError" class="text-sm text-rose-700" role="alert">
            {{ apiError }}
          </p>
          <p v-else-if="isSaved" class="text-sm text-emerald-700" role="status">
            Changes saved successfully.
          </p>
        </div>

        <div class="flex gap-3 sm:justify-end">
          <button
            type="button"
            class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-950 disabled:cursor-not-allowed disabled:opacity-50"
            :disabled="isLocked || isSubmitting || !meta.dirty"
            @click="resetChanges"
          >
            Cancel
          </button>
          <button
            type="submit"
            class="rounded-lg bg-slate-950 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-950 disabled:cursor-not-allowed disabled:bg-slate-400"
            :disabled="isLocked || isSubmitting || !meta.dirty"
          >
            {{ isSubmitting ? 'Saving…' : 'Save changes' }}
          </button>
        </div>
      </div>
    </form>
  </div>
</template>
