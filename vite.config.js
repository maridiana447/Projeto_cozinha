import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/login.js','resources/js/login_aluno.js', 'resources/js/cadastro_funcionario_aula.js', 'resources/js/cadastro_funcionario.js', 'resources/js/cadastro_cardapio.js', 'resources/js/tabela.js', 'resources/js/editar_cardapio.js', 'resources/js/cadastro_aluno.js', 'resources/js/cadastro_alimento.js', 'resources/js/cadastro_lote.js', 'resources/js/cadastro_dicas.js', 'resources/js/editar_dica.js'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
