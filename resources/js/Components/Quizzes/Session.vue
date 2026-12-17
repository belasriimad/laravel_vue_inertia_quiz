<template>
    <div v-if="quiz.isHost">
        <button class="btn btn-primary btn-sm"
            @click="hostQuiz(quiz.id)"
        >
            Host Quiz
        </button>
    </div>
    <div v-else>
        Waiting for the owner to host the quiz.
    </div>
</template>

<script setup>
    import { router } from "@inertiajs/vue3"

    defineProps({
        quiz: Object
    })

    const hostQuiz = (quizId) => {
        router.post(`quizzes/${quizId}/start-session`);
    }
</script>

<style scoped>
</style>