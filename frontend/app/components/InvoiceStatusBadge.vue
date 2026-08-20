<script setup lang="ts">
import type { InvoiceStatus } from '~/types/invoice'

const props = defineProps<{
  status: InvoiceStatus
}>()

const labels: Record<InvoiceStatus, string> = {
  pending: 'Pending',
  approved: 'Approved',
  rejected: 'Rejected'
}

const classes: Record<InvoiceStatus, string> = {
  pending: 'bg-amber-50 text-amber-700 ring-amber-600/20',
  approved: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
  rejected: 'bg-rose-50 text-rose-700 ring-rose-600/20'
}
</script>

<template>
  <span
    class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset"
    :class="classes[props.status]"
  >
    {{ labels[props.status] }}
  </span>
</template>
