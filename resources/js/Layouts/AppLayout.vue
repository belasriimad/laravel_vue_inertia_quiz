<template>
    <Navbar />
    <main>
        <slot /> 
    </main>
</template>

<script setup>
    import Navbar from '@/Components/Navbar.vue';
    import { usePage } from '@inertiajs/vue3';
    import { watch } from 'vue';
    import { useToast } from "vue-toastification";

    const toast = useToast();
    const page = usePage();

    watch(
        () => page.props.flash,
        (flash) => {
            if(flash.success) {
                toast.success(flash.success);
            }

            if(flash.error) {
                toast.error(flash.error);
            }
        },
        {
            immediate: true
        }
    );
</script>

<style scoped>
</style>