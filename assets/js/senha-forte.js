//senha-forte.js - regra de senha forte do SDI, usada pelo cadastro e pela redefinição de senha
//fica num arquivo só para a regra nunca ficar diferente entre as duas telas

function senhaForte(senha) {//recebe a senha digitada e devolve true se ela segue a regra, ou false se não segue
    const maiusculas = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'; //lista de letras que contam como maiúsculas
    const minusculas = 'abcdefghijklmnopqrstuvwxyz';
    const numeros = '0123456789';

    let temMaiuscula = false; //começam todos como "não achei ainda"
    let temMinuscula = false;
    let temNumero = false;
    let temEspecial = false;

    for(let i = 0; i < senha.length; i++) {//passa por cada posição da senha, da primeira até a última
        const letra = senha.charAt(i); //pega a letra que está na posição i
        if(maiusculas.indexOf(letra) !== -1) {//indexOf devolve -1 quando a letra não está na lista
            temMaiuscula = true;
        } else if (minusculas.indexOf(letra) !== -1) {
            temMinuscula = true;
        } else if (numeros.indexOf(letra) !== -1) {
            temNumero = true;
        } else {
            temEspecial = true; //se não é maiúscula, minúscula nem número, conta como caractere especial
        }
    }

    return senha.length >= 8 && temMaiuscula && temMinuscula && temNumero && temEspecial; //só é forte se todas as condições forem verdadeiras
}