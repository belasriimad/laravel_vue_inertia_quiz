<template>
    <AppLayout>
        <div class="container py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="mb-0">Quizzes</h1>
                <Link href="/quizzes/create" 
                    class="btn btn-primary"
                > Add Quiz </Link>
            </div>
            <div class="mt-3" v-if="quizzes.length === 0">
                <div class="alert alert-info">
                    No quizzes yet!
                </div>
            </div>
            <div v-else class="row">
                <div
                    v-for="quiz in quizzes"
                    :key="quiz.id"
                    class="col-md-6 col-lg-4 mb-4"
                >
                    <QuizCard :quiz="quiz" />
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
    import AppLayout from '@/Layouts/AppLayout.vue';
    import QuizCard from '@/Components/Quizzes/QuizCard.vue';
    import { Link } from '@inertiajs/vue3';
    import { listenToEvent } from '../Helpers/event'
    import { onMounted, onUnmounted, ref } from 'vue';

    const props = defineProps({
        quizzes: Array
    });

    const quizzes = ref([...props.quizzes]);

    const listenForQuizHosted = () => {
        listenToEvent('quizzes', 'quiz-hosted', (event) => {

            const quiz = quizzes.value.find(
                quiz => quiz.id === event.session.quiz_id
            )

            if(!quiz) {
                return;
            }

            quiz.session = {
                id: event.session.id,
                code: event.session.code,
                status: event.session.status,
                playerCount: 0,
                hasJoined: false,
            }
        });
    }

    const listenForPlayerJoined = () => {
        listenToEvent('quizzes', 'player-joined', (event) => {

            const quiz = quizzes.value.find(
                quiz => quiz.session?.id === event.session.id
            )

            if(!quiz) {
                return;
            }

            quiz.session.playerCount = event.session.players_count;
        });
    }

    const listenForGameStarted = () => {
        listenToEvent('quizzes', 'game-started', (event) => {

            const quiz = quizzes.value.find(
                quiz => quiz.session?.id === event.session.id
            )

            if(!quiz) {
                return;
            }

            quiz.session.status = event.session.status;
        });
    }

    onMounted(() => {
        listenForQuizHosted();
        listenForPlayerJoined();
        listenForGameStarted();
    })

    onUnmounted(() => {
        window.Echo.leaveChannel('quizzes');
    })
</script>

<style scoped>
</style>