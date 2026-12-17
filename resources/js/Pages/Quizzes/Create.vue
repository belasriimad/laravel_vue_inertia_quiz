<template>
    <AppLayout>
        <div class="container py-5" style="max-width:700px">
            <h1 class="mb-4">Create a Quiz</h1>
            <form @submit.prevent="submitForm">
                <div class="mb-4">
                    <label for="title" class="form-label">Quiz Title</label>
                    <input 
                        type="text" 
                        id="title" 
                        v-model="form.title" 
                        class="form-control" 
                        placeholder="Enter quiz title"
                    />
                    <div v-if="form.errors.title" class="text-danger small">
                        {{ form.errors.title }}
                    </div>
                </div>
                <div 
                    class="card mb-3"
                    v-for="(question, qIndex) in form.questions"
                    :key="qIndex"
                >
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title">Question {{ qIndex + 1 }}</h5>
                            <button 
                                type="button" 
                                class="btn btn-outline-danger btn-sm"
                                @click="removeQuestion(qIndex)"
                                v-if="form.questions.length > 1"
                            >
                                Remove Question
                            </button>
                        </div>
                        <input 
                            type="text" 
                            id="title" 
                            v-model="question.text" 
                            class="form-control mb-1" 
                            placeholder="Enter question text"
                        />
                        <div v-if="form.errors[`questions.${qIndex}.text`]" class="text-danger small mb-3">
                            {{ form.errors[`questions.${qIndex}.text`] }}
                        </div>
                        <div 
                            class="input-group mb-2"
                            v-for="(option, oIndex) in question.options"
                            :key="oIndex"
                        >
                            <div class="d-flex flex-column w-100">
                                <div class="d-flex">
                                    <span class="input-group-text">
                                        <input 
                                            type="radio" 
                                            :name="`correct-${qIndex}`"
                                            :checked="option.is_correct"
                                            @change="setCorrectAnswer(question, oIndex)"
                                        />
                                    </span>
                                    <input 
                                        type="text" 
                                        v-model="option.text" 
                                        class="form-control" 
                                        placeholder="Enter option text"
                                    />
                                    <button 
                                        type="button" 
                                        class="btn btn-sm btn-outline-danger"
                                        @click="removeOption(question, oIndex)"
                                        v-if="question.options.length > 2"
                                    >
                                        Remove
                                    </button>
                                </div>
                                <div v-if="form.errors[`questions.${qIndex}.options.${oIndex}.text`]" class="text-danger small">
                                    {{ form.errors[`questions.${qIndex}.options.${oIndex}.text`] }}
                                </div>
                            </div>
                        </div>
                        <button 
                            type="button" 
                            class="btn btn-sm btn-outline-secondary"
                            @click="addOption(question)"
                        >
                            + Add Option
                        </button>
                    </div>
                </div>
                <button 
                    type="button" 
                    class="btn btn-sm btn-outline-primary mb-4"
                    @click="addQuestion"
                >
                    + Add Question
                </button>
                <div>
                    <button 
                        type="submit" 
                        class="btn btn-sm btn-success"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Saving...' : 'Create Quiz' }}
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>

<script setup>
    import { useForm } from '@inertiajs/vue3'
    import AppLayout from '@/Layouts/AppLayout.vue';

    const form = useForm({
        title: '',
        questions: [
            {
                text: '',
                options: [
                    {
                        text: '',
                        is_correct: true
                    },
                    {
                        text: '',
                        is_correct: false
                    }
                ]
            }
        ],
    })

    const addQuestion = () => {
        form.questions.push({
            text: '',
            options: [
                {
                    text: '',
                    is_correct: true
                },
                {
                    text: '',
                    is_correct: false
                }
            ]
        })
    }

    const addOption = (question) => {
        question.options.push({
            text: '',
            is_correct: false
        })
    }

    const removeQuestion = (index) => {
        form.questions.splice(index, 1)
    }

    const removeOption = (question, index) => {
        if(index <= 1) {
            return;
        }

        question.options.splice(index, 1)

        if(!question.options.some(option => option.is_correct)) {
            question.options[0].is_correct = true
        }
    }

    const setCorrectAnswer = (question, index) => {
        question.options.forEach((option, oIndex) => {
            option.is_correct = oIndex === index
        })
    }

    const submitForm = () => {
        form.post('/quizzes', {
            onSuccess: () => {
                form.reset()
            }
        })
    }
</script>

<style>
</style>