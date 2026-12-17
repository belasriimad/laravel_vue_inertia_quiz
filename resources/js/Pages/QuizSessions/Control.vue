<template>
    <AppLayout>
        <div class="container py-4">
            <div class="row my-3">
                <div class="col-md-10 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <h1 class="mb-3">
                                <span class="text-danger">
                                    Quiz Title:
                                </span>
                                {{ session.quiz.title }}
                            </h1>
                            <p>
                                Quiz code:
                                <strong>
                                    {{ session.code }}
                                </strong>
                            </p>
                            <p>
                                Players:
                                <strong>
                                    {{ session.players.length }}
                                </strong>
                            </p>
                            <div v-if="session.status == 'active'">
                                <p class="py-3">
                                    Answers:
                                    <strong>
                                        {{ answeredPlayers }} / {{ session.players.length }}
                                    </strong>
                                </p>
                                <h3>
                                    <i class="fw-bold">
                                        Quiz in progress...
                                    </i>
                                </h3>
                                <div v-if="session.current_question" class="mt-4">
                                    <h3>
                                        <span class="text-danger">
                                            Question {{ session.current_question.order }}:
                                        </span>
                                        {{ session.current_question.text }}
                                    </h3>
                                    <ul 
                                        v-for="option in session.current_question.options"
                                        :key="option.id"
                                        class="list-group mb-2">
                                            <li class="list-group-item list-group-item-action w-100 text-start"
                                                :class="revealedOptionId === option.id
                                                    ? `bg-success text-white` : ''    
                                                "
                                            >
                                                {{ option.text }}
                                            </li>
                                    </ul>
                                    <button 
                                        v-if="!revealedOptionId && answeredPlayers === session.players.length"
                                        class="btn btn-warning"
                                        @click="revealAnswer(session.id)"    
                                    >
                                        Reveal answer
                                    </button>
                                    <button 
                                        v-if="revealedOptionId"
                                        class="btn btn-primary ms-2"
                                        @click="moveToNextQuestion(session.id)"    
                                    >
                                        Next question
                                    </button>
                                </div>
                            </div>
                            <div v-if="session.status == 'finished'">
                                <h3>
                                    <i class="text-primary fw-bold">
                                        Quiz finished
                                    </i>
                                </h3>
                                <hr>
                                <h3>
                                    Leaderboard
                                </h3>
                                <div 
                                    v-for="(player, index) in page.props.leaderboard"
                                    :key="index"
                                    class="d-flex justify-content-between border-bottom py-2"    
                                >
                                    <span>
                                        {{ index + 1 }}. {{ player.name }}
                                    </span>
                                    <span>
                                        {{ player.score }} points.
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
    import { router, usePage } from "@inertiajs/vue3";
    import { onMounted, onUnmounted, ref } from "vue";
    import AppLayout from '@/Layouts/AppLayout.vue';
    import { listenToEvent } from "../../Helpers/event";

    const page = usePage();

    const props = defineProps({
        session: Object
    });

    const revealedOptionId = ref(
        props.session.revealed_option_id
    );

    const answeredPlayers = ref(
        props.session.players.filter(
            player => player.answers.length > 0
        ).length
    );

    const revealAnswer = (sessionID) => {
        router.post(`/sessions/${sessionID}/reveal-answer`);
    }

    const moveToNextQuestion = (sessionID) => {
        router.post(`/sessions/${sessionID}/next-question`);
    }

    const listenForAnswerSubmitted = () => {
        listenToEvent('quizzes', 'answer-submitted', (event) => {
            answeredPlayers.value = event.answeredPlayers;
        });
    }

    const listenForAnswerRevealed = () => {
        listenToEvent('quizzes', 'answer-revealed', (event) => {
            revealedOptionId.value = event.correctOptionId;
        });
    }

    const listenForNextQuestion = () => {
        listenToEvent('quizzes', 'next-question', (event) => {
            revealedOptionId.value = null;
            answeredPlayers.value = 0;
        });
    }

    onMounted(() => {
        listenForAnswerSubmitted();
        listenForAnswerRevealed();
        listenForNextQuestion();
    })

    onUnmounted(() => {
        window.Echo.leaveChannel('quizzes');
    })
</script>

<style scoped>
</style>