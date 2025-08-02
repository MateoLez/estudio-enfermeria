<template>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <img src="/style/img/error/404.svg">
                <div class="d-flex justify-content-center align-items-center text-center mb-2">
                    <h1>Ups... Esta página no existe, ¿Quieres volver al inicio?</h1>
                </div>
                <div class="d-flex justify-content-center align-items-center text-center">
                    <router-link :to="{ name: 'loading' }" class="btn btn-primary">Volver</router-link>
                </div>
            </div>
        </div>
    </div>
</template>
