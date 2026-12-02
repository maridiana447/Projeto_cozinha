$(document).ready(function (){
    $("#editar").click(function(){
        if($("#categoria").val() == "" || $("#titulo").val() == ""){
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
        formData.append("id_funcionario", funcionario_id);
        formData.append("funcionario_id", funcionario_id);
        formData.append("token", token);
        formData.append("dica_id", $("#dica_id").val());

        $.ajax({
            url: "../api/alterar_dica",
            type: "PUT",
            data: formData,
            processData: false,
            contentType:false,
            success: function(response){
                console.log(response);
                if(response.erro == "n"){
                    Swal.fire({
                        icon: 'success',
                        title: 'Sucesso',
                        text: 'Dica atualizada com sucesso!'
                    }).then(()=>{
                        window.location.reload();
                    });
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Erro ao atualizar dica!'
                    });
                    
                }
            }
        });

    });
});