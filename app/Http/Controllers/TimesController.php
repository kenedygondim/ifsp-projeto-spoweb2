<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TIme;

class TimesController extends Controller
{
    public function salvar (Request $request) {
        $request->validate([
            'nome' => "required|min:2|max:50",
            'pais' => "required|min:2|max:30",
            'estadio' => "required|min:2|max:50",
            'data_fundacao' => "required|date",
            'is_campeao_mundial' => "required|boolean",
            'quantidade_titulos_nacionais' => "required|integer|min:0|max:1000",
            'valor_mercado' => "decimal:0,2"
        ],
        [
        "nome.required" => "O campo 'Nome' deve ser preenchido",
        "nome.min" => "O campo 'Nome' deve ter no mínimo 3 caracteres",
        "nome.max" => "O campo 'Nome' deve ter no máximo 50 caracteres",
        "pais.required" => "O campo 'País' deve ser preenchido",
        "pais.min" => "O campo 'País' deve ter no mínimo 3 caracteres",
        "pais.max" => "O campo 'País' deve ter no máximo 50 caracteres",
        "estadio.required" => "O campo 'Estádio' deve ser preenchido",
        "estadio.min" => "O campo 'Estádio' deve ter no mínimo 3 caracteres",
        "estadio.max" => "O campo 'Estádio' deve ter no máximo 50 caracteres",
        "data_fundacao.required" => "O campo 'Data de fundação' deve ser preenchido",
        "data_fundacao.date" => "A data deve ser válida",
        "is_campeao_mundial.required" => "O campo 'O time já foi campeão Mundial?' deve ter uma seleção",
        "is_campeao_mundial.boolean" => "O valor deve ser 'booleano'",
        "valor_mercado.required" => "O campo 'Valor de mercado' deve ser preenchido",
        "valor_mercado.decimal" => "O campo 'Valor de mercado' deve ser um número com duas casas decimais",
        "quantidade_titulos_nacionais.required" => "O campo 'Quantidade de títulos nacionais' deve ser preenchido",
        "quantidade_titulos_nacionais.integer" => "O campo 'Quantidade de títulos nacionais' deve ser um número inteiro"
        ]);
        $time = new Time();
        $time->fill($request->all());
        $time->save();
        // dd($request);

        return view('cadastrosalvo');
    }




}
