<script setup>
// Define o que o botão pode receber da página pai
const props = defineProps({
  tipo: {
    type: String,
    default: 'geral' // Pode ser 'titulo', 'descricao', 'membro', etc.
  }
});

// Avisa a página que o botão foi clicado e envia o 'tipo' junto
const emit = defineEmits(['click']);

const aoClicar = () => {
  emit('click', props.tipo);
};
</script>

<template>
  <div class="ai-circle-beam" :title="'IA: Sugerir ' + tipo" @click="aoClicar">
    <img src="/projetai/assets/logo_ai.png" alt="AI">
  </div>
</template>

<style scoped>
.ai-circle-beam {
  position: relative;
  width: 48px; /* Aumentado para ser bem visível */
  height: 48px;
  background: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  z-index: 1;
  transition: 0.3s;
  /* IMPORTANTE: Removi o overflow:hidden daqui para o brilho aparecer */
}

/* O rastro de luz (Borda colorida) */
.ai-circle-beam::before {
  content: '';
  position: absolute;
  inset: -5px; /* Define o quanto o brilho "sai" para fora */
  background: linear-gradient(90deg, #00FFFF, #007BFF, #8A2BE2, #00FFFF);
  background-size: 200% 100%;
  animation: border-beam 3s linear infinite;
  filter: blur(3px); /* Brilho mais forte */
  border-radius: 50%;
  z-index: -1;
}

/* O fundo branco (Garante a grossura da borda) */
.ai-circle-beam::after {
  content: '';
  position: absolute;
  inset: 6px; /* Aumentei para 6px: agora a borda colorida vai ficar GIGANTE */
  background: white;
  border-radius: 50%;
  z-index: -1;
}

@keyframes border-beam {
  0% { background-position: 0% 0%; }
  100% { background-position: 200% 0%; }
}

.ai-circle-beam img {
  width: 100%;
  height: 100%;
  object-fit: cover; /* Imagem expandida total */
  border-radius: 50%;
  position: relative;
  z-index: 2;
  display: block;
}

.ai-circle-beam:hover {
  transform: scale(1.1);
}
</style>