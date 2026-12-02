$(document).ready(function(){
    $("#salvar").click(function(){
        if($("#quantidade").val() == "" || $("#data_validade").val() == "" || $("#numero_lote").val() == ""){
            Swal.fire({
                icon: "error",
                title: "Erro",
                text: "Por favor preencha todos os campos!"
            });
            return false;
        }
        let id_alimento = $('#id_alimento').val();
        let funcionario_id = $.cookie('funcionario_id');
        let token = $.cookie('token');
        let formData = new FormData();
        formData.append("id_alimento", $("#id_alimento").val());
        formData.append("quantidade", $("#quantidade").val());
        formData.append("data_validade", $("#data_validade").val());
        formData.append("numero_lote", $("#numero_lote").val());
        formData.append("funcionario_id", funcionario_id);
        formData.append("token", token);
        $.ajax({
            url: "../api/salvar_lote",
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
                        text: 'Lote cadastrado com sucesso!'
                    });
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Erro ao cadastrar lote!'
                    });
                    
                }
            }
        });

    });
});