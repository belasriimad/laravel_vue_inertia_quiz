<template>
    <div class="card h-100 shadow-sm">
        <div class="card-body">
            <div class="card-title mb-3">
                {{ quiz.title }}
            </div>
            <Session 
                v-if="!quiz.session"
                :quiz="quiz"
            />
            <template v-else>
                <Owner 
                    v-if="quiz.isHost"  
                    :session="quiz.session"
                />  
                <Player 
                    v-else
                    :session="quiz.session"
                />  
            </template>
        </div>
    </div>
</template>

<script setup>
    import Session from './Session.vue';
    import Owner from './Owner.vue';
    import Player from './Player.vue';

    defineProps({
        quiz: Object
    })
</script>

<style scoped>
</style>