$(document).ready(function () {

});

function deleta_cardapio(cardapio_id) {

    let funcionario_id = $.cookie('funcionario_id');
    let token = $.cookie('token');
    $.ajax({
        type: "DELETE",
        url: "/api/deletar_cardapio",
        data: {
            funcionario_id: funcionario_id,
            cardapio_id: cardapio_id,
            token: token
        },
        dataType: "json",
        success: function (response) {
            if (response.erro == 'n') {
                Swal.fire({
                    icon: 'success',
                    title: 'Sucesso',
                    text: 'Funcionario deletado com sucesso'
                }).then(() => {
                    location.reload();
                });

            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Erro',
                    text: 'Não foi possível deletar o funcionário. Tente novamente mais tarde.'
                });
            }

        }
    });
}
window.deleta_cardapio = deleta_cardapio;