<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';


  



import { ref } from 'vue'
  const desserts = ref([
    {
      name: 'Nombre',
      cal1: 'Diego Espinzoa',
      cal2: '0101',
      cal3: 'programacion',
      cal4: '45700',
      cal5: 'Ing. Ledin',
      cal6: '2024-1',
      cal7: '50',
      cal8: 'Activo', 
    },
    {
      name: 'Nombre',
      cal1: 'Camila Nuñez',
      cal2: '0108',
      cal3: 'programacion Web',
      cal4: '58000',
      cal5: 'Ing. Jonatan',
      cal6: '2024-8',
      cal7: '55',
      cal8: 'Activo', 
    },
    {
     name: 'Nombre',
      cal1: 'Jorge Espinzoa',
      cal2: '0206',
      cal3: 'programacion Multi',
      cal4: '85690',
      cal5: 'Ing. Abraham',
      cal6: '2024-1',
      cal7: '88',
      cal8: 'inactivo', 
    },
    {
     name: 'Nombre',
      cal1: 'Esteban Espinzoa',
      cal2: '0555',
      cal3: 'Doctrina',
      cal4: '45700',
      cal5: 'Ing. Abraham',
      cal6: '2020-1',
      cal7: '10',
      cal8: 'Activo', 
    },
    {
     name: 'Nombre',
      cal1: 'Pedro cabrera',
      cal2: '0809',
      cal3: 'sistema para negocios',
      cal4: '4852',
      cal5: 'Ing. Jonatan',
      cal6: '2025-1',
      cal7: '50',
      cal8: 'Activo', 
    },
    {
      name: 'Nombre',
      cal1: 'Luis cabrera',
      cal2: '0798',
      cal3: 'desarollo',
      cal4: '35700',
      cal5: 'Ing. Ledin',
      cal6: '2024-3',
      cal7: '80',
      cal8: 'Activo', 
    },
    {
     name: 'Nombre',
      cal1: 'Maria cabrera',
      cal2: '0871',
      cal3: 'SIstemas auto',
      cal4: '78700',
      cal5: 'Ing. Ledin',
      cal6: '2025-2',
      cal7: '41',
      cal8: 'Activo', 
    },
    {
      name: 'Nombre',
      cal1: 'Josue rivera',
      cal2: '0178',
      cal3: 'Principios electronica',
      cal4: '78900',
      cal5: 'Ing. Abraham',
      cal6: '2026-1',
      cal7: '50',
      cal8: 'InActivo', 
    },
    {
      name: 'Nombre',
      cal1: 'Denis Zuniga',
      cal2: '7418',
      cal3: 'Portales Web',
      cal4: '78960',
      cal5: 'Ing. Abraham',
      cal6: '2028-1',
      cal7: '70',
      cal8: 'Activo', 
    },
    {
      name: 'Nombre',
      cal1: 'Alex Funez',
      cal2: '0107',
      cal3: 'Excel para Ingenierias',
      cal4: '98569',
      cal5: 'Ing. Jonatan',
      cal6: '2003-1',
      cal7: '10',
      cal8: 'Inactivo', 
    },
  ])
</script>

<template>
<AuthenticatedLayout>
  <v-container>
    <v-btn color="primary" to="create.vue">
      Crear Enrollments
    </v-btn>  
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
          Nombre
        </th>
        <th class="text-left">
          Codigo
        </th>
        <th class="text-left">
          Descripcion
        </th><th class="text-left">
          Creditos
        </th><th class="text-left">
          Docentes
        </th><th class="text-left">
          Periodo
        </th><th class="text-left">
          Capacidad
        </th><th class="text-left">
          Estado
        </th>
      </tr>
    </thead>
    <tbody>
      <tr
        v-for="item in desserts"
        :key="item.name"
      >
        <td>{{ item.cal1 }}</td>
        <td>{{ item.cal2 }}</td>
        <td>{{ item.cal3 }}</td>
        <td>{{ item.cal4 }}</td>
        <td>{{ item.cal5 }}</td>
        <td>{{ item.cal6 }}</td>
        <td>{{ item.cal7 }}</td>
        <td>{{ item.cal8 }}</td>


       
      </tr>
    </tbody>
  </v-table>
  
   

  </v-container>

</AuthenticatedLayout>
</template>