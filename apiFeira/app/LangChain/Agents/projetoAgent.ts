import { ChatOpenAI } from "@langchain/openai";
import { createAgent, providerStrategy } from "langchain";
import { z } from "zod";

// 1. Captura os argumentos enviados pelo Laravel
const args = process.argv.slice(2);
const tipo = args[0] || 'título';
const texto = args[1] || '';
const chaveDinamica = args[2]; // Recebe a chave API com segurança

// 2. Configura o modelo com a chave que veio do argumento
const model = new ChatOpenAI({
  modelName: "gpt-4o-mini",
  temperature: 0.7,
  apiKey: process.env.OPENAI_API_KEY 
});

// Schema para garantir a resposta em JSON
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

// 3. Lógica de execução que o terminal do Laravel escuta
executarAgenteProjeto(`Sugira um(a) ${tipo} para um projeto de feira de ciências: ${texto}`)
  .then(res => {
    // Escreve o JSON puro na saída padrão
    process.stdout.write(JSON.stringify(res));
    process.exit(0);
  })
  .catch(err => {
    process.stderr.write(err.message);
    process.exit(1);
  });