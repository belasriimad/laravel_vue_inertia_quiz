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
                                Player Name:
                                <strong>
                                    {{ player.user.name }}
                                </strong>
                            </p>
                            <div v-if="session.status == 'active'">
                                <div v-if="!session.current_question">
                                    <h3>
                                        Waiting for the host
                                    </h3>
                                    <p class="text-muted">
                                        The host will start the next question soon.
                                    </p>
                                </div>
                                <div v-else>
                                    <h3 class="mb-4">
                                        <span class="text-danger">
                                            Question {{ session.current_question.order }}:
                                        </span>
                                        {{ session.current_question.text }}
                                    </h3>
                                    <div class="row">
                                        <div class="col-md-8 mx-auto">
                                            <div
                                                v-for="option in session.current_question.options"
                                                :key="option.id"
                                                class="d-flex gap-2 align-items-center mb-3"
                                            >
                                                <button
                                                    @click="submitAnswer(
                                                        session.id, 
                                                        session.current_question.id,
                                                        option.id
                                                    )"  
                                                    class="btn text-start w-100"
                                                    :class="answer && answer.option_id === option.id
                                                        ? `btn-success`
                                                        : `btn-outline-secondary`    
                                                    "
                                                >
                                                    {{ option.text }}    
                                                </button>  
                                                <i 
                                                    v-if="revealedOptionId === option.id"
                                                    class="fa-solid fa-check-double text-success"></i>    
                                                <i 
                                                    v-if="
                                                        revealedOptionId && answer &&
                                                        answer.option_id === option.id &&
                                                        answer.option_id !== revealedOptionId
                                                    "
                                                    class="fa-solid fa-xmark text-danger"></i>                                          
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-if="session.status == 'finished'">
                                <h3>
                                    <i class="text-primary fw-bold">
                                        Quiz finished
                                    </i>
                                </h3>
                                <p>
                                    <span class="text-danger fw-bold">
                                        Your score: 
                                    </span>
                                    <strong>
                                        {{ player.score }} <i>points.</i>
                                    </strong>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
    import { router } from "@inertiajs/vue3";
    import { onMounted, onUnmounted, ref } from "vue";
    import AppLayout from '@/Layouts/AppLayout.vue';
    import { listenToEvent } from "../../Helpers/event";

    const props = defineProps({
        session: Object,
        player: Object,
        answer: Object
    });

    const revealedOptionId = ref(
        props.session.revealed_option_id
    );

    const submitAnswer = (sessionId, questionId, optionId) => {
        router.post(`/sessions/${sessionId}/questions/${questionId}/answer`,
            {
                option_id: optionId
            }
        );
    }

    const listenForAnswerRevealed = () => {
        listenToEvent('quizzes', 'answer-revealed', (event) => {
            revealedOptionId.value = event.correctOptionId;
        });
    }

    const listenForNextQuestion = () => {
        listenToEvent('quizzes', 'next-question', (event) => {
            revealedOptionId.value = null;
            router.reload({
                only: ['session', 'answer']
            })
        });
    }

    const listenForGameFinished = () => {
        listenToEvent('quizzes', 'game-finished', (event) => {
            router.reload({
                only: ['session', 'answer', 'player']
            })
        });
    }

    onMounted(() => {
        listenForAnswerRevealed();
        listenForNextQuestion();
        listenForGameFinished();
    })

    onUnmounted(() => {
        window.Echo.leaveChannel('quizzes');
    })
</script>

<style scoped>
</style>