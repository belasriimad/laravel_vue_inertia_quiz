<template>
    <div>
        <div v-if="session.status === 'lobby'">
            <div v-if="session.playerCount === 0">
                <p class="text-muted mb-2">
                    Waiting for players to join.
                </p>
            </div>
            <div v-else>
                <p class="mb-2">
                    Players:
                    <strong>
                        {{ session.playerCount }}
                    </strong>
                </p>
            </div>
            <div v-if="session.hasJoined">
                <p>
                    <span class="badge bg-warning text-dark">
                        Joined
                    </span>
                </p>
                <p class="text-dark mb-0">
                    <i>Waiting for the owner to start the quiz.</i>
                </p>
            </div>
            <div v-else class="d-flex flex-column justify-content-start">
                <Link href="/quiz/join"
                    class="btn btn-sm btn-success mb-1"
                >
                    Join Quiz
                </Link>
                <p>
                    <span class="badge bg-warning text-dark p-2">
                        Use this code to join the quiz: {{ session.code }}
                    </span>
                </p>
            </div>
        </div>
        <div v-else-if="session.status === 'active'">
            <p class="mb-2">
                Players:
                <strong>
                    {{ session.playerCount }}
                </strong>
            </p>
            <div v-if="session.hasJoined">
                <p class="badge bg-warning text-dark p-2">
                    Quiz started. you can play it from
                    <Link 
                        class="text-dark"
                        :href="`/sessions/${session.id}/play`"
                    >
                        here
                    </Link>
                </p>
            </div>
            <div v-else>
                <p class="badge bg-danger p-2">
                    Quiz started. you can not join.
                </p>
            </div>
        </div>
        <div v-else>
            <p class="mb-2">
                Players:
                <strong>
                    {{ session.playerCount }}
                </strong>
            </p>
            <p class="badge bg-info text-dark mb-0">
                Quiz finished. 
            </p>
        </div>
    </div>
</template>

<script setup>
    import { Link } from '@inertiajs/vue3';

    defineProps({
        session: Object
    })
</script>

<style scoped>
</style>