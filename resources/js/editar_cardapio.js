$(document).ready(function (){
    $("#salvar").click(function(){
        if($("#imagem").val() == "" || $("#turno").val() == ""){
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
        formData.append("turno", $("#turno").val());
        formData.append("funcionario_id", funcionario_id);
        formData.append("token", token);
        formData.append("id_cardapio",id_cardapio);

        $.ajax({
            url: "../api/alterar_cardapio",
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
                        text: 'Cardápio cadastrado com sucesso!'
                    }).then(()=>{
                        window.location.reload();
                    });
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Erro ao cadastrar cardápio!'
                    });
                    
                }
            }
        });

    });
});