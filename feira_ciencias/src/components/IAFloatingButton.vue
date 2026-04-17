<template>
    <div class="ia-wrapper">
        <v-expand-transition>
            <v-card v-if="isOpen" class="chat-window shadow-lg" width="350">
                <v-toolbar class="custom-gradient" density="compact">
                    <v-toolbar-title class="text-body-2 font-weight-bold">Assistente IA</v-toolbar-title>
                    <v-btn icon="mdi-close" size="small" @click="isOpen = false"></v-btn>
                </v-toolbar>

                <v-card-text class="pa-4">
                    <label class="text-caption font-weight-bold">O QUE VAMOS FAZER?</label>
                    <v-select v-model="ajudaIA.campoAlvo" :items="opcoesAjuda" label="Selecione o alvo"
                        variant="outlined" density="compact" class="mt-1"></v-select>

                    <label class="text-caption font-weight-bold">DÊ O CONTEXTO</label>
                    <v-textarea v-model="ajudaIA.contextoUsuario"
                        placeholder="Ex: Quero um projeto de robótica usando sucatas..." variant="outlined" rows="3"
                        no-resize density="compact"></v-textarea>

                    <v-btn block class="mt-2 custom-gradient" :loading="ajudaIA.carregando" @click="solicitarAjudaIA">
                        Pedir Ajuda
                    </v-btn>
                </v-card-text>
            </v-card>
        </v-expand-transition>

        <v-btn icon="mdi-auto-fix" size="large" elevation="8" class="float-btn custom-gradient"
            @click="isOpen = !isOpen"></v-btn>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import api from '@/assets/plugins/axios.js';

const isOpen = ref(false);
const ajudaIA = ref({
    campoAlvo: null,
    contextoUsuario: '',
    carregando: false
});

const opcoesAjuda = [
    { title: 'Melhorar Título', value: 'titulo' },
    { title: 'Gerar Descrição', value: 'descricao' },
    { title: 'Dividir Tarefas', value: 'tarefas' }
];

const solicitarAjudaIA = async () => {
    if (!ajudaIA.value.campoAlvo || !ajudaIA.value.contextoUsuario) return;

    ajudaIA.value.carregando = true;
    try {
        const { data } = await api.post('/ia/assistente', {
            alvo: ajudaIA.value.campoAlvo,
            contexto: ajudaIA.value.contextoUsuario
        });

        // Aqui você pode emitir um evento ou copiar para o clipboard
        alert("IA Sugeriu: " + data.resposta);
    } finally {
        ajudaIA.value.carregando = false;
    }
};
</script>

<style scoped>
.ia-wrapper {
    position: fixed;
    bottom: 30px;
    right: 30px;
    z-index: 9999;
}

/* Degrade Roxo com Azul Brilhante */
.custom-gradient {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%) !important;
    color: white !important;
    box-shadow: 0 4px 15px rgba(37, 117, 252, 0.4) !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
    transition: all 0.3s ease;
}

.custom-gradient:hover {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 6px 20px rgba(106, 17, 203, 0.5) !important;
}

/* Ajuste na janela do chat para combinar */
.chat-window {
    position: absolute;
    bottom: 80px;
    right: 0;
    border-radius: 16px;
    border: 1px solid rgba(106, 17, 203, 0.2);
    overflow: hidden;
}

/* Barra superior do chat acompanhando o estilo */
.chat-header {
    background: linear-gradient(90deg, #6a11cb, #2575fc) !important;
}
</style>