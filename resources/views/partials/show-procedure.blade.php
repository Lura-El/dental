
<div class="text-[18px] m-4"> 
           
    <p><strong>Treatment: </strong><span>{{$procedure->treatment ?? 'N/A'}}</span></p>
    <p><strong>Amount:</strong> <span>{{$procedure->amount ?? 'N/A'}}</span></p>
    <p><strong>Next Appointment: </strong><span>{{$procedure->next_appointment ?? 'N/A'}}</span></p>
    <p><strong>Notes:</strong> <span>{{$procedure->notes ?? 'N/A'}}</span></p>
    <p><strong>Dentist:</strong> Dr. {{$procedure->assign_dentist ?? 'N/A'}}</></p>

</div>        

        
