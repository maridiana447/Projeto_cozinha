$(document).ready(function(){
    $("#salvar").click(function(){
        if($("#nome").val() == "" || $("#unidade_medida").val() == "" || $("#categoria").val() == "" || $("quantidade").val() == "" || $("#qtd_minima") == "" || $("#data_validade") == "" || $("#numero_lote") == ""){
            Swal.fire({
                icon: "error",
                title: "Erro",
                text: "Por favor preencha todos os campos!"
            });
            return false;
        }
        let funcionario_id = $.cookie('funcionario_id');
        let token = $.cookie('token');
        let formData = new FormData();
        formData.append("nome", $("#nome").val());
        formData.append("unidade_medida", $("#unidade_medida").val());
        formData.append("categoria", $("#categoria").val());
        formData.append("quantidade", $("#quantidade").val());
        formData.append("qtd_minima", $("#qtd_minima").val());
        formData.append("data_validade", $("#data_validade").val());
        formData.append("numero_lote", $("#numero_lote").val());
        formData.append("funcionario_id", funcionario_id);
        formData.append("token", token);
        $.ajax({
            url: "../api/salvar_alimento",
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
                        text: 'Alimento cadastrado com sucesso!'
                    });
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Erro ao cadastrar alimento!'
                    });
                    
                }
            }
        });

    });
});