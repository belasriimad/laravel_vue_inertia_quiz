<template>
    <AppLayout>
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <h1 class="text-center mb-4">
                                Join Quiz
                            </h1>
                            <p class="text-center text-muted mb-4">
                                Enter the 6-character quiz code to join.
                            </p>
                            <form @submit.prevent="joinGame">
                                <div class="mb-3">
                                    <label for="code" class="form-label">
                                        Quiz Code
                                    </label>
                                    <input 
                                        type="text" 
                                        v-model="form.code"
                                        class="form-control text-center text-uppercase" 
                                        maxlength="6"
                                        placeholder="ABC123"
                                        autocomplete="off"    
                                    >
                                    <!-- we will display the form validation errors -->
                                    <div
                                        v-if="form.errors.code"
                                        class="text-danger small mt-1"
                                    >
                                        {{ form.errors.code }}
                                    </div>
                                </div>
                                <button class="btn btn-primary w-100">
                                    {{ form.processing ? 'Joining...' : 'Join Quiz' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
    import { useForm } from '@inertiajs/vue3';
    import AppLayout from '../../Layouts/AppLayout.vue';

    const form = useForm({
        code: ''
    })

    const joinGame = () => {
        form.post('/quiz/join');
    }
</script>

<style scoped>
</style>