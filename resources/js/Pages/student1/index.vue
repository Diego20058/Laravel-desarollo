<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

 import { ref } from 'vue'

  const desserts = ref([
    {
      name: 'ID',
      cal: '0101200503909',
    },
    {
      name: 'Nombres',
      cal: 'Diego Jafate Espinza',
    },
    {
      name: 'Facultad',
      cal: 262,
    },
    {
      name: 'Telefono',
      cal: 89194545,
    },
    {
      name: 'Correo',
      cal: 'diego@example.com',
    },
    {
      name: 'Edad',
      cal: 22,
    },
  ])


</script>

<template>
<AuthenticatedLayout>

  <v-container>
    <v-btn color="primary">Botón Vuetify</v-btn>


  
    <template v-slot:actions>
      <v-btn
        append-icon="mdi-chevron-right"
        color="red-lighten-2"
        text="Book Activity"
        variant="outlined"
        block
      ></v-btn>
    </template>
  <v-table theme="dark">
    <thead>
      <tr>
        <th class="text-left">
          ID
        </th>
        <th class="text-left">
          Nombres
        </th>
        <th class="text-left">
          Facultad
        </th><th class="text-left">
          Telefono
        </th><th class="text-left">
          Correo
        </th><th class="text-left">
          Edad
        </th>
      </tr>
    </thead>
    <tbody>
      <tr
        v-for="item in desserts"
        :key="item.name"
      >
        <td>{{ item.cal }}</td>
        <td>{{ item.cal }}</td>
        <td>{{ item.cal }}</td>
        <td>{{ item.cal }}</td>
        <td>{{ item.cal }}</td>
        <td>{{ item.cal }}</td>
      </tr>
    </tbody>
  </v-table>
  
  </v-container>



</AuthenticatedLayout>
</template>