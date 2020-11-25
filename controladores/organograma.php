<!DOCTYPE html>

<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Organograma | GOV</title>
</head>
<body>
    <div id="chart_div"></div>
      <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
      <script type="text/javascript">
             google.charts.load('current', {
        packages: ["orgchart"]
      });
       google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
          var data = new google.visualization.DataTable();
          data.addColumn('string', 'Name');
          data.addColumn('string', 'Manager');
          data.addColumn('string', 'ToolTip');        
          data.addRows([
          [{
              'v': 'CEO',
              'f': '<div style="color:blue; font-size: 20px;"><strong>Emesa</strong><div style="color:black; font-size: 18px;">CEO</div><div style="color:green; font-style:italic; font-size: 15px;">esidente</div></div>'
            },
            '', 'esidente'
          ],           
          [{
              'v': 'Diretor',
              'f': 'Diretor'
            },
            'CEO', ''
          ], 
          ['Setorok', 'CEO', ''], 
          ['Microemesa', 'CEO', ''],  
          ['Gerente <div style="color:green; font-style:italic; font-size: 13px;">Vice esidente</div>', 'CEO', 'Vice esidente'],  
          ['Sub', 'Gerente <div style="color:green; font-style:italic; font-size: 13px;">Vice esidente</div>', ''], 
          ['Casa', 'CEO', ''],   
          ['Geral', 'CEO', ''], 
          ['SS', 'CEO', ''],  
          ['1', 'Sub', ''],  
          ['2', 'Sub', ''], 
          ['3', 'Sub', ''], 
          ['4', 'Sub', ''],   
          ['campo1', 'Sub', ''], 
          ['campo2', 'campo1', ''], 
          ['campo3', 'campo1', ''], 
          ['campo4', 'campo3', ''],       

        ]); 
        // Crie um gráfico / Create the chart.
        var chart = new google.visualization.OrgChart(document.getElementById('chart_div'));

        // Desenhe o gráfico, definindo a opção allow Html como true para as dicas de ferramentas / Draw the chart, setting the allowHtml option to true for the tooltips.
        chart.draw(data, {
          'allowHtml': true

        });
      }
    </script>  
<br><br><br><br><br><br><br><br><br><br><br>
<a href="../index.php" id="">Pesquise Novamente</a>
</body>
</html>