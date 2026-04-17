<script setup>
import { ref, computed } from 'vue';
import { useAuthStore } from '@/stores/authStore'; // Importa a store de autenticação
import { useDisplay } from 'vuetify';
import router from '@/router';

const authStore = useAuthStore(); // Inicia a store
const {mobile} = useDisplay()
// Controle da gaveta de navegação para telas mobile
const drawer = ref(true);

// MAPEAMENTO DE PERFIS (Exemplo baseado nas suas rotas)
// 1: Administrador
// 2: Aluno
// 3: Orientador
// 4: Avaliador

// Lista completa de todos os links de navegação possíveis
const allNavLinks = [
  {
    title: 'Home',
    to: '/home',
    icon: 'mdi-view-dashboard-outline'
  },
  {
    title: 'Submeter Projetos',
    to: '/projetos',
    icon: 'mdi-folder-plus-outline',
    meta: { requiredTypeId: [1, 2] } // Visível para Admin e Aluno
  },
  {
    title: 'Banco de Projetos',
    to: '/banco-projetos',
    icon: 'mdi-database-outline',
    // Sem 'meta', visível para todos os usuários logados
  },
  {
    title: 'Meus Projetos Orientados',
    to: '/projetos/orientados',
    icon: 'mdi-human-male-board-outline',
    meta: { requiredTypeId: [1] } // Visível para Admin e Orientador
  },
  {
    title: 'Aprovações de projetos',
    to: '/avaliacoes',
    icon: 'mdi-clipboard-check-outline',
    meta: { requiredTypeId: [1, 4] } // Visível para Admin e Avaliador
  },
  {
    title: 'Minhas Avaliações',
    to: '/minhas-avaliacoes',
    icon: 'mdi-clipboard-clock-outline',
    meta: { requiredTypeId: [1, 3, 4] } // Visível para Aluno, Orientador e Avaliador
  },
  {
    title: 'Resultados de Avaliações',
    to: '/ranking-projetos',
    icon: 'mdi-clipboard-check-outline',
    meta: { requiredTypeId: [1] } // Visível para Aluno, Orientador e Avaliador
  },
  {
    title: 'Gerenciar Avaliacoes',
    to: '/admin/avaliacoes',
    icon: 'mdi-clipboard-edit-outline',
    meta: { requiredTypeId: [1] } // Visível para Admin
  },
  {
    title: 'Eventos',
    to: '/eventos',
    icon: 'mdi-calendar-star-outline',
    meta: { requiredTypeId: [1, 4] }
  },
];

// Filtra os links de navegação baseado no tipo de usuário logado
const visibleNavLinks = computed(() => {
  return allNavLinks.filter(link => {
    // Se o link tem uma restrição de perfil
    if (link.meta && link.meta.requiredTypeId) {
      // Retorna true se o ID do tipo de usuário estiver na lista de permissões do link
      return link.meta.requiredTypeId.includes(authStore.user?.id_tipo_usuario);
    }
    // Se não há restrição, o link é visível para todos
    return true;
  });
});

// Gera as iniciais do nome do usuário para o avatar
const userInitials = computed(() => {
  if (!authStore.userName) return '';
  const names = authStore.userName.split(" ");
  if (names.length > 1) {
    return `${names[0][0]}${names[names.length - 1][0]}`.toUpperCase();
  }
  return names[0].substring(0, 2).toUpperCase();
});

// Função de logout que chama a ação da store
function logout() {
  authStore.logout();
}
</script>

<template>
  <div>
    <v-app-bar  app color="green-darken-4" flat border>
      <v-app-bar-nav-icon v-if="mobile" @click="drawer = !drawer"></v-app-bar-nav-icon>
      <template #title>
        <p @click="$router.push('/home')"> 
          Projetaí
        </p>
      </template>
      <v-spacer></v-spacer>
      <!-- <v-toolbar-title class="font-weight-bold text-white flex-grow-0 mr-4">
        Projetaí
      </v-toolbar-title> -->

      <!-- <div class="d-none d-md-flex flex-grow-1 justify-space-around px-4">
        <v-btn v-for="link in visibleNavLinks" :key="link.title" :to="link.to" variant="text" size="medium"
          class="text-none flex-grow-1">
          {{ link.title }}
        </v-btn>
      </div> -->

      <!-- <v-tabs>
        <v-tab v-for="link in visibleNavLinks" :key="link.title">{{ link.title }}</v-tab>


      </v-tabs> -->


      <v-menu offset-y>
        <template v-slot:activator="{ props }">
          <v-btn v-bind="props" variant="text" class="px-2 text-none">
            <v-avatar color="white" size="32" class="mr-2">
              <v-img v-if="authStore.userPhotoUrl" :src="authStore.userPhotoUrl" alt="Foto do usuário" cover></v-img>
              <span v-else class="text-green-darken-4 font-weight-bold text-caption">
                {{ userInitials }}
              </span>
            </v-avatar>

            <span class="d-none d-lg-flex text-capitalize text-white">
              {{ authStore.userName }}
            </span>
            <v-icon class="ml-1 text-white">mdi-chevron-down</v-icon>
          </v-btn>
        </template>

        <v-list density="compact">
          <v-list-item link to="/profile">
            <template v-slot:prepend>
              <v-icon>mdi-account-circle-outline</v-icon>
            </template>
            <v-list-item-title>Meu Perfil</v-list-item-title>
          </v-list-item>
          <v-divider></v-divider>
          <v-list-item link @click="logout">
            <template v-slot:prepend>
              <v-icon color="error">mdi-logout</v-icon>
            </template>
            <v-list-item-title class="text-error">Sair</v-list-item-title>
          </v-list-item>
        </v-list>
      </v-menu>
    </v-app-bar>

    <v-navigation-drawer v-model="drawer" app>
      <v-list nav>
        <v-list-item v-for="link in visibleNavLinks" :key="link.title" :to="link.to" :prepend-icon="link.icon"
          :title="link.title" link></v-list-item>
      </v-list>
    </v-navigation-drawer>
  </div>
</template>

<style scoped>
.v-btn {
  height: 100% !important;
  border-radius: 0 !important;
  /* Remove arredondado para o preenchimento ser quadrado */
  text-transform: none !important;
  transition: background-color 0.3s ease;
  padding: 0 20px !important;
  position: relative;
}

/* 2. Remove os efeitos padrão do Vuetify que dão aquele cinza arredondado */
:deep(.v-btn__overlay),
:deep(.v-btn__underlay) {
  display: none !important;
}

/* 3. Define a cor do preenchimento quando passa o mouse ou está ativo */
/* Troque o 'rgba' pela cor que você desejar (ex: um verde mais claro ou escuro) */
.v-btn:hover,
.v-btn--active {
  background-color: rgba(255, 255, 255, 0.15) !important;
  /* Preenchimento leve */
  color: white !important;
}

/* 4. Opcional: Se quiser a barrinha embaixo TAMBÉM, mantenha isso: */
.v-btn::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 0;
  height: 4px;
  /* Barrinha um pouco mais grossa no pé */
  background-color: #A5D6A7;
  /* Tom de verde claro para destacar */
  transition: width 0.3s ease;
}

.v-btn:hover::after,
.v-btn--active::after {
  width: 100%;
}
</style>