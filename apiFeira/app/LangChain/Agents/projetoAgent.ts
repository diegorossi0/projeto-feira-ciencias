import { ChatOpenAI } from "@langchain/openai";
import { createAgent, providerStrategy } from "langchain";
import { z } from "zod";

// Configuração do modelo usando a sua chave do .env
const model = new ChatOpenAI({
  modelName: "gpt-4o-mini",
  temperature: 0.7,
  apiKey:apiKey: process.env.OPENAI_API_KEY

});

// Schema para garantir que a IA responda exatamente o que o Vue precisa
const schema = z.object({
  sugestao: z.string()
});

export async function executarAgenteProjeto(pergunta: string) {
  const agent = await createAgent({
    model,
    tools: [],
    responseFormat: providerStrategy(schema),
    systemPrompt: "Você é um especialista em Feiras de Ciências. Retorne apenas o JSON com a sugestão direta."
  });

  const result = await agent.invoke({ 
    "messages": [{"role": "user", "content": pergunta }]
  });

  return result.structuredResponse;
}

// --- LOGICA DE EXECUÇÃO EDITADA PARA ES MODULES ---
const args = process.argv.slice(2);
const tipo = args[0] || 'título';
const texto = args[1] || '';

executarAgenteProjeto(`Sugira um(a) ${tipo} para: ${texto}`)
  .then(res => {
    // Escreve direto na saída padrão e encerra
    process.stdout.write(JSON.stringify(res));
    process.exit(0);
  })
  .catch(err => {
    process.stderr.write(err.message);
    process.exit(1);
  });