<template>
    <div>
        <div class="d-flex flex-column" v-if="session.status === 'lobby'">
            <p class="mb-2">
                Players:
                <strong>
                    {{ session.playerCount }}
                </strong>
            </p>
            <p class="text-muted"
                v-if="session.playerCount === 0"
            >
                Waiting for players to join.
            </p>
            <p class="text-muted"
                v-else
            >
                Players have joined.
            </p>
            <button class="btn btn-sm btn-primary"
                v-if="session.playerCount > 0"
                @click="startGame(session.id)"
            >
                Start Quiz
            </button>
        </div>
        <div class="d-flex flex-column" v-else-if="session.status === 'active'">
            <p class="mb-2">
                Players:
                <strong>
                    {{ session.playerCount }}
                </strong>
            </p>
            <p class="badge bg-warning text-dark p-2">
                Quiz started. you can control it from
                <Link 
                    class="text-dark"
                    :href="`/sessions/${session.id}/control`"
                >
                    here
                </Link>
            </p>
        </div>
        <div v-else>
            <p class="mb-2">
                Players:
                <strong>
                    {{ session.playerCount }}
                </strong>
            </p>
            <p class="badge bg-info text-dark">
                Quiz finished. 
            </p>
            <p>
                <Link 
                    class="btn btn-sm btn-secondary"
                    :href="`/sessions/${session.id}/control`"
                >
                    View Quiz
                </Link>
            </p>
        </div>
    </div>
</template>

<script setup>
    import { Link, router } from "@inertiajs/vue3";

    defineProps({
        session: Object
    })

    const startGame = (sessionID) => {
        router.post(`/sessions/${sessionID}/start-game`);
    }
</script>

<style scoped>
</style>