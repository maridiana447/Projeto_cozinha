$(document).ready(function(){
    $("#salvar").click(function(){
        if($("#nome").val() == "" || $("#cpf").val() == "" || $("#email").val() == "" || $("#senha").val() == "" || $("#data_nascimento") == ""){
            Swal.fire({
                icon: "error",
                title: "Erro",
                text: "Por favor preencha todos os campos!"
            });
            return false;
        }

        let formData = new FormData();
        formData.append("nome", $("#nome").val());
        formData.append("cpf", $("#cpf").val());
        formData.append("data_nascimento", $("#data_nascimento").val());
        formData.append("email", $("#email").val());
        formData.append("senha", $("#senha").val());
        $.ajax({
            url: "../api/aluno_cadastro",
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
                        text: 'Aluno cadastrado com sucesso!'
                    });
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Erro ao cadastrar aluno!'
                    });
                    
                }
            }
        });

    });
});