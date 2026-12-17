<template>
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="/">Quiz App</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">
                        {{ page.props.auth.user.name }}
                    </a>
                </li>
                <li class="nav-item">
                    <button class="btn btn-outline-danger btn-sm mt-1"
                        @click="logout"
                    >
                        Logout
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>
</template>

<script setup>
    import { router, usePage } from "@inertiajs/vue3";

    const page = usePage();

    const logout = () => {
        router.post('/user/logout');
    }

</script>

<style scoped>
</style>