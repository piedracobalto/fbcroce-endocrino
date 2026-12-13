@extends('home')

@section('content')
    <h2 class="text-center text-3xl font-bold text-gray-800 mb-2">Servicios</h2>

    <h3 class="text-center text-2xl font-bold text-gray-800 mb-8">Consultas presenciales y virtuales de endocrinología</h3>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-3xl mx-auto mb-8">
        <div class="w-full h-64 sm:h-72 rounded-lg overflow-hidden bg-gray-100">
            <img 
                src="{{ asset('img/oficina.webp') }}" 
                alt="Consultorio" 
                class="object-cover w-full h-full"
            >
        </div>
        <div class="w-full h-64 sm:h-72 rounded-lg overflow-hidden bg-gray-100">
            <img 
                src="{{ asset('img/oficina-doctora.webp') }}" 
                alt="Atención en consultorio" 
                class="object-cover w-full h-full"
            >
        </div>
    </div>

    <!-- ¿Qué es la endocrinología? -->
    <div class="mb-8">
        <h3 class="text-xl font-semibold text-gray-700 mb-2">🔎 ¿Qué es la endocrinología?</h3>
        <p class="text-gray-700 text-justify">
            La endocrinología es la especialidad médica dedicada al estudio, diagnóstico y tratamiento de las enfermedades del sistema endocrino y del metabolismo. Las hormonas intervienen en numerosas funciones del organismo, como el crecimiento, la reproducción, el metabolismo energético y la salud ósea.
        </p>
    </div>

    <!-- Áreas de atención -->
    <div>
        <h3 class="text-xl font-semibold text-gray-700 mb-4">🩺 Áreas de atención</h3>
        <p class="text-gray-700 mb-4 text-justify">
            Me dedico al diagnóstico, tratamiento y seguimiento de enfermedades endocrinas y metabólicas, con especial interés en la salud ósea y el metabolismo mineral.
        </p>

        <!-- Lista de servicios -->
        <ul class="list-disc list-inside space-y-3 text-gray-700">
            <li>
                <strong>Osteología y metabolismo mineral:</strong> osteoporosis, osteopenia, fracturas por fragilidad, alteraciones del metabolismo del calcio y fósforo, hiperparatiroidismo, hipoparatiroidismo, déficit de vitamina D y enfermedades óseas poco frecuentes, como osteomalacia, raquitismo e hipofosfatasia.
            </li>
            <li>
                <strong>Tiroides:</strong> hipotiroidismo, hipertiroidismo, nódulos tiroideos y enfermedades autoinmunes tiroideas.
            </li>
            <li>
                <strong>Metabolismo y nutrición:</strong> diabetes mellitus, resistencia a la insulina, obesidad y alteraciones del perfil lipídico.
            </li>
            <li>
                <strong>Salud hormonal y reproductiva:</strong> síndrome de ovario poliquístico, alteraciones del ciclo menstrual, climaterio y menopausia, alteraciones de la libido y trastornos hormonales masculinos.
            </li>
            <li>
                <strong>Hipófisis y glándulas suprarrenales:</strong> hiperprolactinemia, prolactinomas, acromegalia, enfermedad de Cushing e insuficiencia suprarrenal.
            </li>
            <li>
                <strong>Alteraciones hormonales de la piel y el cabello:</strong> hirsutismo, acné y caída del cabello de origen hormonal.
            </li>
        </ul>
    </div>
@endsection