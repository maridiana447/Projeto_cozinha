$(document).ready(function(){
    $("#salvar").click(function(){
        if($("#titulo").val() == "" || $("#categoria").val() == ""){
            Swal.fire({
                icon: "error",
                title: "Erro",
                text: "Por favor preencha todos os campos!"
            });
            return false;
        }
        let funcionario_id = $.cookie('funcionario_id');
        let token = $.cookie('token');

        let file = $('#imagem')[0].files[0];
        if (file && file.size > 100000000) {
            swal.fire({
                icon: "warning",
                title:"Imagem muito grande",
                text: "a imagem deve ter no máximo 100MB"
            });
            return;
        }
        let formData = new FormData();
        if (file){
            formData.append("imagem", file);
        }
        formData.append("titulo", $("#titulo").val());
        formData.append("descricao", $("#descricao").val());
        formData.append("categoria", $("#categoria").val());
        formData.append('id_funcionario', funcionario_id);
        formData.append("funcionario_id", funcionario_id);
        formData.append("token", token);

        $.ajax({
            url: "../api/salvar_dica",
            type: "POST",
            data: formData,
            processData: false,
            contentType:false,
            success: function(response){
                console.log(response);
                if(response.erro == "n"){
                    Swal.fire({
                        icon: 'success',
                        title: 'Sucesso',
                        text: 'Dica cadastrada com sucesso!'
                    });
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Erro ao cadastrar dica!'
                    });
                    
                }
            }
        });

    });
});
function deletar_dica(dica_id) {
    console.log("ID recebido:", dica_id);

    let funcionario_id = $.cookie('funcionario_id');
    let token = $.cookie('token');
    $.ajax({
        type: "DELETE",
        url: "/api/deletar_dica",
        data: {
            funcionario_id: funcionario_id,
            dica_id: dica_id,
            token: token
        },
        dataType: "json",
        success: function (response) {
            console.log(response);
            console.log("Erro recebido:", response.erro);
            if (response.erro == 'n') {
                Swal.fire({
                    icon: 'success',
                    title: 'Sucesso',
                    text: 'Dica deletada com sucesso'
                }).then(() => {
                    location.reload();
                });

            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Erro',
                    text: 'Não foi possível deletar a dica. Tente novamente mais tarde.'
                });
            }

        }
    });
}
window.deletar_dica = deletar_dica;