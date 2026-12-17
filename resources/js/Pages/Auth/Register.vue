<template>
    <div class="container">
        <div class="row my-5">
            <div class="col-md-6 mx-auto">
                <h1 class="mb-4">Register</h1>
                <form @submit.prevent="submitForm">
                    <div class="mb-4">
                        <label for="name" class="form-label">Name</label>
                        <input 
                            type="text" 
                            id="name" 
                            v-model="form.name" 
                            class="form-control" 
                            placeholder="Enter your name"
                        />
                        <div v-if="form.errors.name" class="text-danger small">
                            {{ form.errors.name }}
                        </div>
                    </div>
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
                            {{ form.processing ? 'Saving...' : 'Create Account' }}
                        </button>
                    </div>
                    <a href="/user/login" class="d-block text-center mt-3">
                        Already have an account? Login
                    </a>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
    import { useForm } from '@inertiajs/vue3'

    const form = useForm({
        name: '',
        email: '',
        password: ''
    })

    const submitForm = () => {
        form.post('/user/create', {
            onSuccess: () => {
                form.reset()
            }
        })
    }

</script>