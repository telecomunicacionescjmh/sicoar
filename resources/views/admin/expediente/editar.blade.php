
@extends('layouts.admin')

@section('title', 'Editar Expediente')

@section('content')
 <script type="text/javascript">
    // validaciones numeros y guion
    function numerosguion(e)
    {
      key = e.keyCode || e.which;
        tecla = String.fromCharCode(key).toLowerCase();
        letras = "0123456789";
        especiales = [45];
     
        tecla_especial = false
        for(var i in especiales)
        {
          if(key == especiales[i])
          {
             tecla_especial = true;
             break;
          } 
        }       
        if(letras.indexOf(tecla)==-1 && !tecla_especial)
            return false;
    }

    function cadenadetexto(e)
    {        
      var cadena=document.getElementsByName("vchNo_expediente")[0].value;
      
      var repeticion = 0;
      var contarnumdecaracter = 0;
      var contnoexpcero = 0;
      var izqcero = 0;
      var contizqcero = 0;

      for(i=0;i<cadena.length;i++)
      {
        if(izqcero == 0)
        {
          if(cadena.charAt(i) != '-')
          {
            if(cadena.charAt(i) == 0)
            {
              contizqcero = 1;
            }
          }
          izqcero = 1;
        }
        if(cadena.charAt(i) == '-')
        {
          repeticion++;
        }          
        contarnumdecaracter++;
      }

      if(contarnumdecaracter !=0)
      {          
          // condicion para ver si hay un solo guio   
          if(contizqcero == 0)
          {     
            if((cadena.indexOf('-') != -1) && repeticion == 1)
            {
              //contar cuantos caracteres hay despues del guion
              var contaranioexp = 0;
              var contarnoexp = 0;
              var concatenaranio = 0;
              var valorconcatenar = true;
              var valor = false;
              var textonoexp = 0;

              //Contar cuantos caracteres trae el año y concaternar el año
              for(i=0;i<cadena.length;i++)
              {
                if(cadena.charAt(i) == '-')
                {
                  valor=true;            
                }
                else
                {
                  if (valor== true) 
                  { 
                    contaranioexp++;

                    if(valorconcatenar == true)
                    {
                      concatenaranio = cadena.charAt(i);
                      valorconcatenar = false;
                    }
                    else
                    {
                      concatenaranio = concatenaranio+cadena.charAt(i);
                    }
                  }
                  else
                  {                  
                   contarnoexp++;
                   textonoexp = cadena.charAt(i);
                  }
                }
              }

              //validacion para que el numero de expediente sea mayor a "0"              
              if(contarnoexp == 1 && textonoexp == 0)
              {
                  alert("El numero de expediente no puede ser 0, Vuelva a capturar");
                  self.document.registro.vchNo_expediente.value = "";
                  document.getElementById(vchNo_expediente).focus();
              }
              else
              {
                var fecha = new Date();
                var ano = fecha.getFullYear();

                if (concatenaranio <= 2013 || concatenaranio > ano) 
                {
                  alert("El año de expediente no existe, Vuelva a capturar");
                  self.document.registro.vchNo_expediente.value = "";  
                  document.getElementById(vchNo_expediente).focus();
                }
                else
                {
                  if (contarnoexp == 0 || contaranioexp != 4) 
                  {
                    alert("La estructura del numero de expediente esta mal, Vuelva a capturar");
                    self.document.registro.vchNo_expediente.value = "";  
                    document.getElementById(vchNo_expediente).focus();
                  }
                }
              }         
            }    
            else
            {
              alert("La estructura del numero de expediente esta mal, Vuelva a capturar");
              self.document.registro.vchNo_expediente.value = "";
              document.getElementById(vchNo_expediente).focus();
            }
          }
          else
          {
              alert("El numero de expediente no puede iniciar con CERO");
              self.document.registro.vchNo_expediente.value = "";
              document.getElementById(vchNo_expediente).focus();
          }
      }   
    }
 </script>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h1 class="h4 mb-0">Editar expediente #{{ $expediente->id }}</h1>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('expedientes.actualizar', $expediente) }}" method="POST" name="registro">
                    @csrf
                    @method('PUT')

                    @include('admin.expediente._form', ['expediente' => $expediente])
                    

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            Guardar cambios
                        </button>
                        <a href="{{ route('expedientes.index') }}"
                            class="btn btn-outline-secondary">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
