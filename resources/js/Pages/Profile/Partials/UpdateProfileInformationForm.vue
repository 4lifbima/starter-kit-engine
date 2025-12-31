<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Camera } from 'lucide-vue-next';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const user = usePage().props.auth.user;
const photoPreview = ref(null);

const form = useForm({
    name: user.name,
    email: user.email,
    foto_profile: null,
});

const selectPhoto = () => {
    document.getElementById('photo-input').click();
};

const updatePhotoPreview = (event) => {
    const file = event.target.files[0];
    if (!file) return;

    form.foto_profile = file;
    
    const reader = new FileReader();
    reader.onload = (e) => {
        photoPreview.value = e.target.result;
    };
    reader.readAsDataURL(file);
};

const getAvatarUrl = () => {
    if (photoPreview.value) {
        return photoPreview.value;
    }
    if (user.foto_profile) {
        return `/storage/${user.foto_profile}`;
    }
    return `https://ui-avatars.com/api/?name=${encodeURIComponent(user.name)}&background=b30202&color=fff&size=128`;
};

const submit = () => {
    form.post(route('profile.update'), {
        forceFormData: true,
        preserveScroll: true,
    });
};
</script>

<template>
    <section>
        <header>
            <h2 class="text-lg font-bold text-gray-900">
                Profile Information
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Update your account's profile information and email address.
            </p>
        </header>

        <form @submit.prevent="submit" class="mt-6 space-y-6">
            <!-- Profile Photo -->
            <div>
                <InputLabel value="Profile Photo" />
                <div class="mt-2 flex items-center gap-6">
                    <div class="relative">
                        <img 
                            :src="getAvatarUrl()" 
                            alt="Profile" 
                            class="w-24 h-24 rounded-2xl object-cover border-4 border-white shadow-lg"
                        >
                        <button 
                            type="button"
                            @click="selectPhoto"
                            class="absolute -bottom-2 -right-2 p-2 bg-brand text-white rounded-xl shadow-lg hover:bg-brand-dark transition-colors"
                        >
                            <Camera class="w-4 h-4" />
                        </button>
                    </div>
                    <div class="text-sm text-gray-500">
                        <p>Click the camera icon to upload a new photo.</p>
                        <p class="text-xs text-gray-400 mt-1">JPG, PNG, GIF up to 2MB</p>
                    </div>
                </div>
                <input 
                    type="file" 
                    id="photo-input" 
                    class="hidden" 
                    accept="image/*"
                    @change="updatePhotoPreview"
                >
                <InputError class="mt-2" :message="form.errors.foto_profile" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <InputLabel for="name" value="Full Name" />
                    <TextInput
                        id="name"
                        type="text"
                        class="mt-1 block w-full"
                        v-model="form.name"
                        required
                        autofocus
                        autocomplete="name"
                    />
                    <InputError class="mt-2" :message="form.errors.name" />
                </div>

                <div>
                    <InputLabel for="email" value="Email Address" />
                    <TextInput
                        id="email"
                        type="email"
                        class="mt-1 block w-full"
                        v-model="form.email"
                        required
                        autocomplete="username"
                    />
                    <InputError class="mt-2" :message="form.errors.email" />
                </div>
            </div>

            <div v-if="mustVerifyEmail && user.email_verified_at === null">
                <p class="mt-2 text-sm text-gray-800">
                    Your email address is unverified.
                    <Link
                        :href="route('verification.send')"
                        method="post"
                        as="button"
                        class="rounded-md text-sm text-brand underline hover:text-brand-dark focus:outline-none"
                    >
                        Click here to re-send the verification email.
                    </Link>
                </p>

                <div
                    v-show="status === 'verification-link-sent'"
                    class="mt-2 text-sm font-medium text-green-600"
                >
                    A new verification link has been sent to your email address.
                </div>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-gray-100">
                <PrimaryButton :disabled="form.processing">
                    Save Changes
                </PrimaryButton>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p v-if="form.recentlySuccessful" class="text-sm text-green-600 font-medium">
                        ✓ Saved successfully!
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>
