<?php

namespace Src\Transportist\Infrastructure\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Src\Transportist\Infrastructure\Eloquent\Models\Transportist;

class TransportistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //City::factory(2)->create();
        $transportistas = [
            [
                'codigo' => '1', 
                'cedula' => '0503675431',
                'nombre' => 'MENDOZA CEDEÑO ANTHONNY PATRICIO',
                'celular' => ' ',
                'vehiculo' => ' ',
                'placa_vehiculo' => 'GPH 2804',
                'transporte' => ' ',
                'destino' => ' ',
                'observaciones' => ' ',
                
            ], 

            [
                'codigo' => '2', 
                'cedula' => '1311961567',
                'nombre' => 'ZAVALA PONCE ANGEL ANTONIO',
                'celular' => ' ',
                'vehiculo' => ' ',
                'placa_vehiculo' => 'GBN 1615',
                'transporte' => ' ',
                'destino' => ' ',
                'observaciones' => ' ',
                
            ], 

            [
                'codigo' => '3', 
                'cedula' => '0923282537',
                'nombre' => 'CRESPIN ORRALA FABRICIO ALEJANDRO',
                'celular' => ' ',
                'vehiculo' => ' ',
                'placa_vehiculo' => 'GBN 1682',
                'transporte' => ' ',
                'destino' => ' ',
                'observaciones' => ' ',
                
            ], 

            [
                'codigo' => '4', 
                'cedula' => '0927001636',
                'nombre' => 'BAYAS PERALTA CARLOS JUNIOR',
                'celular' => ' ',
                'vehiculo' => ' ',
                'placa_vehiculo' => 'GBN 1609',
                'transporte' => ' ',
                'destino' => ' ',
                'observaciones' => ' ',
                
            ], 

            [
                'codigo' => '5', 
                'cedula' => '0804657062',
                'nombre' => 'ZAMBRANO LUNA CRISTOPHER JOEL',
                'celular' => ' ',
                'vehiculo' => ' ',
                'placa_vehiculo' => 'GBN 6305',
                'transporte' => ' ',
                'destino' => ' ',
                'observaciones' => ' ',
                
            ], 


            [
                'codigo' => '6', 
                'cedula' => '1311628950',
                'nombre' => 'RODRIGUEZ GARCIA ANDRES ALEJANDRO',
                'celular' => ' ',
                'vehiculo' => ' ',
                'placa_vehiculo' => 'GBP 7644',
                'transporte' => ' ',
                'destino' => ' ',
                'observaciones' => ' ',
                
            ], 

            [
                'codigo' => '7', 
                'cedula' => '1350731954',
                'nombre' => 'CHOEZ BRAVO DIEGO GERMAN',
                'celular' => ' ',
                'vehiculo' => ' ',
                'placa_vehiculo' => 'GBP 7465',
                'transporte' => ' ',
                'destino' => ' ',
                'observaciones' => ' ',
                
            ], 

            [
                'codigo' => '8', 
                'cedula' => '0916391188',
                'nombre' => 'PERALTA GOMEZCOELLO ANGEL ALBERTO',
                'celular' => ' ',
                'vehiculo' => ' ',
                'placa_vehiculo' => 'GBP 1708',
                'transporte' => ' ',
                'destino' => ' ',
                'observaciones' => ' ',
                
            ], 


            [
                'codigo' => '9', 
                'cedula' => '0201265147',
                'nombre' => 'CHIMBORAZO SIMALIZA ANGEL GUILLERMO',
                'celular' => ' ',
                'vehiculo' => ' ',
                'placa_vehiculo' => 'GBP 1706',
                'transporte' => ' ',
                'destino' => ' ',
                'observaciones' => ' ',
                
            ], 

            [
                'codigo' => '10', 
                'cedula' => '1316402633',
                'nombre' => 'CHEVEZ GARCIA BRYAN DAVID',
                'celular' => ' ',
                'vehiculo' => ' ',
                'placa_vehiculo' => 'GBP 1710',
                'transporte' => ' ',
                'destino' => ' ',
                'observaciones' => ' ',
                
            ], 

            [
                'codigo' => '11', 
                'cedula' => '0925084337',
                'nombre' => 'GANCHOZO DELGADO RONALD FABIAN',
                'celular' => ' ',
                'vehiculo' => ' ',
                'placa_vehiculo' => 'GBP 1709',
                'transporte' => ' ',
                'destino' => ' ',
                'observaciones' => ' ',
                
            ], 
 
        ];

        Transportist::factory()->createMany($transportistas);
    }
}
