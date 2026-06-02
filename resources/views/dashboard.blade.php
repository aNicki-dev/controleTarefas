<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <script src="https://cdn.jsdelivr.net/npm/echarts/dist/echarts.min.js"></script>

    <link rel="stylesheet" href="{{ asset('css/dash.css') }}">

</head>
<body>
<header>
        <nav class="navbar">
            <img class="logo" src="{{ asset('imagens/logo.png') }}" />
            <div class="nomeSite">Fluxo de Tarefas</div>
            <ul class="nav-links">
                <li><a href="{{ url('/home') }}">Início</a></li>
                <li><a href="{{ url('/tarefa') }}">Tarefa</a></li>
                <li><a href="{{ url('/consulta') }}">Consultas</a></li>
                <li><a href="{{ url('/contato') }}">Contato</a></li>
                <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li><a href="{{ url('/logout') }}">Sair</a></li>
            </ul>
        </nav>
</header>

<div class="container">

    <h1>Dashboard de Tarefas</h1>

    <div class="graficos">

        <div class="card">
            <h2>Status das tarefas</h2>
            <div id="grafico"></div>
        </div>

        <div class="card">
            <h2>Concluídas x Não concluídas</h2>
            <div id="graficoBarra"></div>
        </div>

    </div>

</div>

<script>

/////////////////////////
// GRÁFICO DE PIZZA
/////////////////////////

var chart = echarts.init(
    document.getElementById('grafico')
);

var optionPie = {

tooltip:{
    trigger:'item'
},

legend:{
    top:'5%',
    left:'center'
},

color:[
    '#f44336',
    '#4CAF50',
    '#a855f7'
],

series:[
{
    name:'Tarefas',

    type:'pie',

    radius:['40%','70%'],

    itemStyle:{
        borderRadius:10,
        borderColor:'#fff',
        borderWidth:2
    },

    label:{
        show:false
    },

    emphasis:{
        label:{
            show:true,
            fontSize:15
        }
    },

    data:[

        {
            value: {{ $pendentes }},
            name:'Pendente'
        },

        {
            value: {{ $concluidas }},
            name:'Concluída'
        },

        {
            value: {{ $andamento }},
            name:'Em andamento'
        }

    ]
}
]

};

chart.setOption(optionPie);


/////////////////////////
// GRÁFICO DE BARRAS
/////////////////////////

var barra = echarts.init(
    document.getElementById('graficoBarra')
);

var optionBar = {

tooltip:{
    trigger:'axis'
},

xAxis:{
    type:'category',

    data:[
        'Concluídas',
        'Não concluídas'
    ]
},

yAxis:{
    type:'value'
},

series:[
{
    type:'bar',

    barWidth:'40%',

    label:{
        show:true,
        position:'top'
    },

    data:[

        {
            value:{{ $concluidas }},
            itemStyle:{
                color:'#4CAF50'
            }
        },

        {
            value:{{ $naoConcluidas }},
            itemStyle:{
                color:'#f44336'
            }
        }

    ],

    itemStyle:{
        borderRadius:[10,10,0,0]
    }

}
]

};

barra.setOption(optionBar);


window.addEventListener(
'resize',
function(){

    chart.resize();

    barra.resize();

});

</script>


</body>
</html>