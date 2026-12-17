<template>
    <div class="container">
        <div class="row my-5">
            <div class="col-md-6 mx-auto">
                <h1 class="mb-4">Login</h1>
                <form @submit.prevent="submitForm">
                    <div class="mb-4">
                        <label for="email" class="form-label">Email</label>
                        <input 
                            type="email" 
                            id="email" 
                            v-model="form.email" 
                            class="form-control" 
                            placeholder="Enter your email"
                        />
                        <div v-if="form.errors.email" class="text-danger small">
                            {{ form.errors.email }}
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input 
                            type="password" 
                            id="password" 
                            v-model="form.password" 
                            class="form-control" 
                            placeholder="Enter your password"
                        />
                        <div v-if="form.errors.password" class="text-danger small">
                            {{ form.errors.password }}
                        </div>
                    </div>
                    <div>
                        <button 
                            type="submit" 
                            class="btn btn-sm btn-success"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? 'Submitting...' : 'Log In' }}
                        </button>
                    </div>
                    <a href="/user/create" class="d-block text-center mt-3">
                        Need an account? Register
                    </a>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
    import { useForm } from '@inertiajs/vue3'

    const form = useForm({
        email: '',
        password: ''
    })

    const submitForm = () => {
        form.post('/user/login', {
            onSuccess: () => {
                form.reset()
            }
        })
    }

</script>