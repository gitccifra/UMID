<template>
    <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Profile Updating Approval</h3>
            </div>

            <div class="box-body">
                <div v-if = "meminfo.approved_by==''">
                       <div class="col-md-6">
                      <div class="box box-warning">
                            <div class="box-header with-border">
                                 <h5 class="box-title">Previous</h5>
                            </div>

                            <div class="box-body">
<div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
              <li class="active"><a href="#tab_1" data-toggle="tab" aria-expanded="false">Personal</a></li>
              <li class=""><a href="#tab_2" data-toggle="tab" aria-expanded="false">Identification</a></li>
              <li class=""><a href="#tab_3" data-toggle="tab" aria-expanded="true">Contacts</a></li>
              <li class=""><a href="#tab_4" data-toggle="tab" aria-expanded="true">Address</a></li>
              <li class=""><a href="#tab_5" data-toggle="tab" aria-expanded="false">Employment</a></li>
              <li class=""><a href="#tab_6" data-toggle="tab" aria-expanded="false">Family Affiliates</a></li>
              <li class=""><a href="#tab_7" data-toggle="tab" aria-expanded="true">Vehicle Ownership</a></li>
              <li class=""><a href="#tab_8" data-toggle="tab" aria-expanded="true">BOD Resolution</a></li>
              <li class=""><a href="#tab_9" data-toggle="tab" aria-expanded="true">Recruitment</a></li>
            </ul>
            <div class="tab-content">
              <div class="tab-pane active" id="tab_1">

                  <h6>Personal Profile</h6>
                <ul class="nav nav-stacked">
                <li><a href="#">UMID <span class="pull-right badge bg-blue">{{meminfo.fk_umid}}</span></a></li>
                <li><a href="#">Firstname <span class="pull-right badge bg-blue">{{meminfo.firstname}}</span></a></li>
                <li><a href="#">Middlename <span class="pull-right badge bg-blue">{{meminfo.middlename}}</span></a></li>
                <li><a href="#">Lastname <span class="pull-right badge bg-blue">{{meminfo.lastname}}</span></a></li>
                <li><a href="#">Birthday <span class="pull-right badge bg-blue">{{meminfo.birthday}}</span></a></li>
                <li><a href="#">Contact. No. <span class="pull-right badge bg-blue">{{meminfo.contact_no}}</span></a></li>
              </ul>
              </div>
              <!-- /.tab-pane -->
              <div class="tab-pane" id="tab_2">
              i am 2
              </div>
              <!-- /.tab-pane -->
              <div class="tab-pane" id="tab_3">
               i am 3
              </div>
              <!-- /.tab-pane -->
              <!-- /.tab-pane -->
              <div class="tab-pane " id="tab_4">
               i am 4
              </div>
              <!-- /.tab-pane -->
              <!-- /.tab-pane -->
              <div class="tab-pane " id="tab_5">
               i am 5
              </div>
              <!-- /.tab-pane -->
              <!-- /.tab-pane -->
              <div class="tab-pane " id="tab_6">
                i am 6
              </div>
              <!-- /.tab-pane -->
              <!-- /.tab-pane -->
              <div class="tab-pane " id="tab_7">
               i am 7
              </div>
              <!-- /.tab-pane -->
              <!-- /.tab-pane -->
              <div class="tab-pane " id="tab_8">
               i am 8
              </div>
              <!-- /.tab-pane -->
              <!-- /.tab-pane -->
              <div class="tab-pane" id="tab_9">
                i am 9
              </div>
              <!-- /.tab-pane -->
            </div>
            <!-- /.tab-content -->
          </div>
                            </div>

                      </div>                   
                </div>

                <div class="col-md-6">
                        <div class="box box-success">
                            <div class="box-header with-border">
                                 <h5 class="box-title">New</h5>
                            </div>

                            <div class="box-body">
                                    <!-- start of new  -->
                                <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
              <li class="active"><a href="#tab_1" data-toggle="tab" aria-expanded="false">Personal</a></li>
              <li class=""><a href="#tab_2" data-toggle="tab" aria-expanded="false">Identification</a></li>
              <li class=""><a href="#tab_3" data-toggle="tab" aria-expanded="true">Contacts</a></li>
              <li class=""><a href="#tab_4" data-toggle="tab" aria-expanded="true">Address</a></li>
              <li class=""><a href="#tab_5" data-toggle="tab" aria-expanded="false">Employment</a></li>
              <li class=""><a href="#tab_6" data-toggle="tab" aria-expanded="false">Family Affiliates</a></li>
              <li class=""><a href="#tab_7" data-toggle="tab" aria-expanded="true">Vehicle Ownership</a></li>
              <li class=""><a href="#tab_8" data-toggle="tab" aria-expanded="true">BOD Resolution</a></li>
              <li class=""><a href="#tab_9" data-toggle="tab" aria-expanded="true">Recruitment</a></li>
            </ul>
            <div class="tab-content">
              <div class="tab-pane active" id="tab_1">
                <b>How to use:</b>

                <p>Exactly like the original bootstrap tabs except you should use
                  the custom wrapper <code>.nav-tabs-custom</code> to achieve this style.</p>
                A wonderful serenity has taken possession of my entire soul,
                like these sweet mornings of spring which I enjoy with my whole heart.
                I am alone, and feel the charm of existence in this spot,
                which was created for the bliss of souls like mine. I am so happy,
                my dear friend, so absorbed in the exquisite sense of mere tranquil existence,
                that I neglect my talents. I should be incapable of drawing a single stroke
                at the present moment; and yet I feel that I never was a greater artist than now.
              </div>
              <!-- /.tab-pane -->
              <div class="tab-pane" id="tab_2">
              i am 2
              </div>
              <!-- /.tab-pane -->
              <div class="tab-pane" id="tab_3">
               i am 3
              </div>
              <!-- /.tab-pane -->
              <!-- /.tab-pane -->
              <div class="tab-pane " id="tab_4">
               i am 4
              </div>
              <!-- /.tab-pane -->
              <!-- /.tab-pane -->
              <div class="tab-pane " id="tab_5">
               i am 5
              </div>
              <!-- /.tab-pane -->
              <!-- /.tab-pane -->
              <div class="tab-pane " id="tab_6">
                i am 6
              </div>
              <!-- /.tab-pane -->
              <!-- /.tab-pane -->
              <div class="tab-pane " id="tab_7">
               i am 7
              </div>
              <!-- /.tab-pane -->
              <!-- /.tab-pane -->
              <div class="tab-pane " id="tab_8">
               i am 8
              </div>
              <!-- /.tab-pane -->
              <!-- /.tab-pane -->
              <div class="tab-pane" id="tab_9">
                i am 9
              </div>
              <!-- /.tab-pane -->
            </div>
            <!-- /.tab-content -->
          </div>
                                    <!-- end of new -->
                            </div>

                      </div>   
                </div>

           

                </div>


                <div v-else>
                   <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-check"></i> Notice!</h4>
                Information of this member on this particular update is already <strong>Approved</strong>. Kindly search for {{meminfo.lastname}}, {{meminfo.firstname}} {{meminfo.middlename}} for
                more info.
              </div>
                </div>

                

            </div>
             <div class="box-footer">
                    <button type="submit" class="btn btn-success" @click="updateForm()" >Approve</button>
                    <button type="submit" class="btn btn-danger" >Reject</button>
            </div>
    </div>
</template>


<style lang="scss">
  	@import '../../assets/member.scss';
    @import '~noty/src/noty.scss';
    @import "~noty/src/themes/mint.scss";
    @import url("http://localhost:8080/umid/meshmeshrepomesh/resources/js/vue/assets/elementicon.css");

</style>

<script>
    import axios from 'axios'
    import Noty from 'noty'
    import {Tabs, Tab} from 'vue-tabs-component'
    import VueTabs from 'vue-nav-tabs'
    import VTab from 'vue-nav-tabs'
    import Swal from 'sweetalert2'

    export default {
        props:['baseUrl', 'memberInfo'],
        components: {

        },
        data: function(){
            return{
                meminfo: this.memberInfo,
                homeUrl: this.baseUrl
            }
        },
      
        methods: {
            
            dawbi()
            {
                console.log('sdf');
            //window.location.href=this.baseUrl+'/umidupdatetrail/view?id='+this.meminfo.id;
            },

            updateForm()
            {
                 Swal({
                title: 'Member Approval Confirmation',
                text: "Are you sure you want to Approve the member information? This action cannot be undone.",
                type: "question",
                showCancelButton: true,
                confirmButtonText: 'Proceed',
                confirmButtonColor: '#d33',
  				confirmButtonClass: 'btn btn-success',
                focusConfirm: false,
                focusCancel: false,
                cancelButtonText: 'Cancel',
  				cancelButtonClass: 'btn',
                reverseButtons: true,
                background: '#fff',
                width: '400px',
                padding: 0
                    }).then((willProceed)=>{
                           if(willProceed.value)
                           {
                             //window.location.href=this.baseUrl+'/umidupdatetrail/view?id='+this.meminfo.id
                            let data = new FormData()
                            
                             data.set('to_approve_info', JSON.stringify(this.meminfo))

                            axios.post(this.homeUrl+'/umidupdatetrail/approve-profile-update', data).then((result)=>{
                                  let res  = result.data;
                                  
                                  console.log(res);

                                new Noty({
                                              theme: 'mint',
                                              type: 'success' ,
                                              layout: 'topRight',
                                              text: 'Member Temp. Info successfully saved. Please proceed to #@@$! for approval.',
                                              timeout: 2500,
                                              callbacks:{
                                               
                                                  onClose: (() => {
                                                    console.log(window.location.href=this.baseUrl+'/umidupdatetrail/view?id='+this.meminfo.id);
                                                        })
                                              }
                                            
                                          }).show();

                                         
                                          

                                  
                                  
                                  })
                           
                           }

                           else
                           {
                            
                           }
                    }).catch(function(error){
                        console.log(error.message)
                    });



            }

        }

    }



</script>
