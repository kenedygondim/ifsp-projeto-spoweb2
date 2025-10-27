<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Cadastro') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="/cadastrar" method="post">
                        @csrf
                        <!-- Nome do Time -->
                        <div>
                            <x-input-label for="naome" :value="__('Nome')" />
                            <x-text-input id="nome" class="block mt-1 w-full" type="text" name="nome" :value="old('nome')" required />
                            <x-input-error :messages="$errors->get('nome')" class="mt-2" />
                        </div>

                        <!-- País -->
                        <div>
                            <x-input-label for="pais" :value="__('País')" />
                            <x-text-input id="pais" class="block mt-1 w-full" type="text" name="pais" :value="old('pais')" required/>
                            <x-input-error :messages="$errors->get('pais')" class="mt-2" />
                        </div>

                        <!-- Estádio -->
                        <div>
                            <x-input-label for="estadio" :value="__('Estádio')" />
                            <x-text-input id="estadio" class="block mt-1 w-full" type="text" name="estadio" :value="old('estadio')" required />
                            <x-input-error :messages="$errors->get('estadio')" class="mt-2" />
                        </div>

                        <!-- Data de fundação -->
                        <div>
                            <x-input-label for="data_fundacao" :value="__('Data de Fundacao')" />
                            <x-text-input id="data_fundacao" class="block mt-1 w-full" type="date" name="data_fundacao" :value="old('data_fundacao')" required/>
                            <x-input-error :messages="$errors->get('data_fundacao')" class="mt-2" />
                        </div>

                        <!-- Campeão mundial? -->
                        <div>
                            <x-input-label for="is_campeao_mundial" :value="__('O time já foi campeão Mundial?')" />

                            <input id="is_campeao_mundial_true" type="radio" name="is_campeao_mundial" value="1" />
                            <label for="is_campeao_mundial_true">Sim</label>

                            <input id="is_campeao_mundial_falso" type="radio" name="is_campeao_mundial" value="0" />
                            <label for="is_campeao_mundial_falso">Não</label>

                            <x-input-error :messages="$errors->get('is_campeao_mundial')" class="mt-2" />
                        </div>

                        <!-- Quantidade de titulos nacionais -->
                        <div>
                            <x-input-label for="quantidade_titulos_nacionais" :value="__('Quantidade de títulos nacionais')" />
                            <x-text-input id="quantidade_titulos_nacionais" min="0" class="block mt-1 w-full" type="number" name="quantidade_titulos_nacionais" :value="old('quantidade_titulos_nacionais')" required/>
                            <x-input-error :messages="$errors->get('quantidade_titulos_nacionais')" class="mt-2" />
                        </div>

                        <!-- Valor de mercado -->
                        <div>
                            <x-input-label for="valor_mercado" :value="__('Valor de mercado')" />
                            <x-text-input id="valor_mercado" class="block mt-1 w-full" type="number" name="valor_mercado" :value="old('valor_mercado')" required />
                            <x-input-error :messages="$errors->get('valor_mercado')" class="mt-2" />
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <p> </p>

                                <x-primary-button class="ms-4">
                                    {{ __('Cadastrar') }}
                                </x-primary-button>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
