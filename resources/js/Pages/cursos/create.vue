<script setup>
 import { ref } from 'vue'

  const Nombre = ref('')
  const NombreRules = [
    value => {
      if (value?.length >= 3) return true
      return 'First name must be at least 3 characters.'
    },
  ]

  const Codigo = ref('123')
  const CodigoRules = [
    value => {
      if (/[^0-9]/.test(value)) return true
      return 'Last name can not contain digits.'
    },
  ]

  const Descripcion = ref('123')
  const DescripcionRules = [
    value => {
      if (/[^0-9]/.test(value)) return true
      return 'Last name can not contain digits.'
    },
  ]

  const Creditos = ref('123')
  const CreditosRules = [
    value => {
      if (/[^0-9]/.test(value)) return true
      return 'Last name can not contain digits.'
    },
  ]

  const Docentes = ref('123')
  const DocentesRules = [
    value => {
      if (/[^0-9]/.test(value)) return true
      return 'Last name can not contain digits.'
    },
  ]
  const Periodo = ref('123')
  const PeriodoRules = [
    value => {
      if (/[^0-9]/.test(value)) return true
      return 'Last name can not contain digits.'
    },
  ]
   const Capacidad = ref('123')
  const CapacidadRules = [
    value => {
      if (/[^0-9]/.test(value)) return true
      return 'Last name can not contain digits.'
    },
  ]
   const Estado = ref('123')
  const EstadoRules = [
    value => {
      if (/[^0-9]/.test(value)) return true
      return 'Last name can not contain digits.'
    },
  ]
  
</script>

<template>
<v-sheet class="mx-auto" width="300">
    <v-form fast-fail @submit.prevent>
      <v-text-field
        v-model="Nombre"
        :rules="NombreRules"
        label="Nombre"
      ></v-text-field>

      <v-text-field
        v-model="Codigo"
        :rules="CodigoRules"
        label="Codigo"
      ></v-text-field>

       <v-text-field
        v-model="Descripcion"
        :rules="DescripcionRules"
        label="Descripcion"
      ></v-text-field>

       <v-text-field
        v-model="Creditos"
        :rules="CreditosRules"
        label="Creditos"
      ></v-text-field>

      <v-text-field
        v-model="Docentes"
        :rules="DocentesRules"
        label="Docente"
      ></v-text-field>

      <v-text-field
        v-model="Periodo"
        :rules="PeriodoRules"
        label="Periodo"
      ></v-text-field>

      <v-text-field
        v-model="Capacidad"
        :rules="CapacidadRules"
        label="Capacidad"
      ></v-text-field>

      <v-text-field
        v-model="Estado"
        :rules="EstadoRules"
        label="Estado"
      ></v-text-field>


      <v-btn class="mt-2" type="submit" block>Submit</v-btn>
    </v-form>
  </v-sheet>
</template>

<style scoped>

</style>