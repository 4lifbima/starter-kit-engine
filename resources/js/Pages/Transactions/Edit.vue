<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { ArrowLeft } from 'lucide-vue-next';

const props = defineProps({
    transaction: Object,
});

const form = useForm({
    type: props.transaction.type,
    category: props.transaction.category || '',
    amount: props.transaction.amount,
    status: props.transaction.status,
    description: props.transaction.description || '',
});

const submit = () => {
    form.put(route('transactions.update', props.transaction.id));
};
</script>

<template>
    <Head title="Edit Transaction" />

    <AdminLayout>
        <div class="max-w-2xl mx-auto">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Edit Transaction</h2>
                    <p class="text-gray-500 text-sm">Update transaction details.</p>
                </div>
                <Link :href="route('transactions.index')" class="flex items-center gap-2 text-gray-600 hover:text-brand font-medium transition-colors">
                    <ArrowLeft class="w-4 h-4" />
                    Back
                </Link>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden">
                <form @submit.prevent="submit" class="p-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <InputLabel for="type" value="Type" />
                            <select 
                                id="type" 
                                v-model="form.type" 
                                class="mt-1 block w-full border-gray-300 focus:border-brand focus:ring-brand rounded-xl shadow-sm h-[42px]"
                            >
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                            </select>
                            <InputError class="mt-2" :message="form.errors.type" />
                        </div>

                        <div>
                            <InputLabel for="status" value="Status" />
                            <select 
                                id="status" 
                                v-model="form.status" 
                                class="mt-1 block w-full border-gray-300 focus:border-brand focus:ring-brand rounded-xl shadow-sm h-[42px]"
                            >
                                <option value="completed">Completed</option>
                                <option value="pending">Pending</option>
                                <option value="failed">Failed</option>
                            </select>
                            <InputError class="mt-2" :message="form.errors.status" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <InputLabel for="category" value="Category" />
                            <TextInput id="category" type="text" class="mt-1 block w-full" v-model="form.category" placeholder="e.g. Sales, Marketing" />
                            <InputError class="mt-2" :message="form.errors.category" />
                        </div>

                        <div>
                            <InputLabel for="amount" value="Amount ($)" />
                            <TextInput id="amount" type="number" step="0.01" class="mt-1 block w-full" v-model="form.amount" required placeholder="0.00" />
                            <InputError class="mt-2" :message="form.errors.amount" />
                        </div>
                    </div>

                    <div>
                        <InputLabel for="description" value="Description (Optional)" />
                        <textarea 
                            id="description" 
                            v-model="form.description" 
                            class="mt-1 block w-full border-gray-300 focus:border-brand focus:ring-brand rounded-xl shadow-sm"
                            rows="3"
                            placeholder="Add any notes..."
                        ></textarea>
                        <InputError class="mt-2" :message="form.errors.description" />
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                        <Link :href="route('transactions.index')" class="px-6 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-bold hover:bg-gray-50 transition-all">Cancel</Link>
                        <PrimaryButton 
                            class="px-8 py-2.5 rounded-xl bg-brand hover:bg-brand-dark text-white shadow-glow" 
                            :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing"
                        >
                            Save Changes
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
