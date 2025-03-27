<template>
    <div class="program-container">
      <!-- Logo -->
      <div class="logo-section">
        <img src="../assets/patoune_projekt_128.png" alt="Logo de l'organisme" />
      </div>
  
      <!-- Titre du programme -->
      <div class="title-section">
        <h1>{{ programTitle }}</h1>
      </div>
  
      <!-- Responsable -->
      <div class="responsible-section">
        <p>Responsable : {{ responsibleName }}</p>
      </div>
  
      <!-- Liste des modules sous forme de table -->
      <div class="modules-section">
        <h3>Liste des modules</h3>
        <table>
          <thead>
            <tr>
              <th>Nom du module</th>
              <th>Lien</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="module in modules" :key="module.id">
              <td>{{ module.name }}</td>
              <td>
                <a href="#" @click.prevent="viewModuleDetails(module.id)">Détails</a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    name: 'ProgramView',
    data() {
      return {
        programTitle: 'Nom du Programme', // Statique pour l'instant
        responsibleName: 'Jean Dupont',   // Statique pour l'instant
        modules: [                        // Données statiques pour l'exemple
          { id: '1', name: 'Module 1' },
          { id: '2', name: 'Module 2' },
          { id: '3', name: 'Module 3' },
        ],
      };
    },
    methods: {
      viewModuleDetails(moduleId) {
        console.log(`Afficher les détails du module ${moduleId}`);
        // this.$router.push(`/module/${moduleId}`);
      },
    },
  };
  </script>
  
  <style scoped>
  .program-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
  }
  
  .logo-section {
    text-align: center;
    margin-bottom: 20px;
  }
  
  .title-section {
    margin-bottom: 10px;
  }
  
  .responsible-section {
    margin-bottom: 20px;
  }
  
  .modules-section {
    margin-top: 20px;
  }
  
  table {
    width: 100%;
    border-collapse: collapse;
  }
  
  th, td {
    padding: 10px;
    text-align: left;
    border-bottom: 1px solid #ddd;
  }
  
  th {
    background-color: #f5f5f5;
  }
  
  tr:hover {
    background-color: #f9f9f9;
  }
  
  a {
    color: #007bff;
    text-decoration: none;
  }
  
  a:hover {
    text-decoration: underline;
  }
  </style>