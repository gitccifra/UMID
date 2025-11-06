<template>
    <div class="box box-default color-palette-box">
        <div class="box-header with-border">
          <h3 class="box-title"><i class="fa fa-tag"></i> FOR APPROVAL <small> Member Information Update</small></h3> 
        </div>
        <div class="box-body">
        <div style="margin-top:15px;">

        </div>
         <el-row :gutter="5">
             
              <el-col :span="20">
                 <el-input v-model="filterText"></el-input>
              </el-col>
               <el-col :span="4">
                 <el-popover
                    placement="top"
                    width="200"
                    v-model="visible2">
                    <p>This will cause the grid to sort again losing all the selected updates. Continue?</p>
                    <div style="text-align: right; margin: 0">
                      <el-button size="mini" type="text" @click="visible2 = false">cancel</el-button>
                      <el-button type="primary" size="mini" @click="goSort()">confirm</el-button>
                    </div>
                    <el-button slot="reference">Find</el-button>
                  </el-popover>
              </el-col>
         </el-row>

          <el-table
            ref="multipleTable"
            highlight-current-row
            :data="approvalList"
            height="350"
            @selection-change="handleSelectionChange"
            style="width: 100%; margin-bottom:10px;"
           >
            <el-table-column
            type="selection"
        
            width="55">
            </el-table-column>
            <el-table-column
            label="Date Updated"
            property="date_created"
            sortable
            width="190">
            </el-table-column>
            <el-table-column
            property="umid"
            sortable
            label="UMID"
            width="120">
            </el-table-column>
            <el-table-column
            property="fullname"
            sortable
            label="Name"
            >
            </el-table-column>
            <el-table-column
      
              label="Module Type"
            >
                  <template slot-scope="scope">
                    <el-tag
                      :type="getType(scope.row.module)"
                      disable-transitions>{{scope.row.module}}</el-tag>
                  </template>
            </el-table-column>

            <el-table-column>
                 <template slot-scope="scope">
                      
                        <el-button
                        size="mini"
                        type="info"

                        @click="hitMeView(scope.row)"
                        >View Update</el-button>
                 </template>

            </el-table-column>
        </el-table>

                        <el-button
                        style="float: left"
                        size="mini"
                        type="success"
                        @click.native.prevent="saveClicked()"
                        >Approve Selected</el-button>

                        <el-button
                        style="float: right"
                        size="mini"
                        type="danger"
                        @click.native.prevent="disapproveClicked()"
                        >Disapprove Selected</el-button>

                        
          <!-- /.row -->
        </div>
        <!-- /.box-body -->

            <header-update-details :model="dataPass" @select="checkSelected"  v-if = "showModal"  @close = "showModal = false">
    
            </header-update-details>

            <id-update-details :model="dataPass" @select="checkSelectedID" v-if = "showIDModal"  @close = "showIDModal = false">
            </id-update-details>

            <fam-update-details :model="dataPass" @select="checkSelectedFam" v-if = "showFamModal"  @close = "showFamModal = false">
            </fam-update-details>

            <vehicle-update-details :model="dataPass" @select="checkSelectedVehicle" v-if = "showVehicleModal"  @close = "showVehicleModal = false">
            </vehicle-update-details>

    </div>
</template>
<style lang="scss">
  	@import '../../assets/member.scss';
    @import '~noty/src/noty.scss';
    @import "~noty/src/themes/mint.scss";

</style>


<script>
  import Swal from 'sweetalert2'
  import axios from 'axios'
  import Noty from 'noty'

export default {


    props: ['forApproval'],

    data: function(){
         return   {
         search: '',
         multipleSelection: [],
         filterText: '',
         approvalList: this.forApproval,
         showModal: false,
         showIDModal: false,
         showFamModal: false,
         showVehicleModal: false,
         visible2: false,
         dataPass: [],
         }
    },

    methods: {
      
      getType(moduletype)
      {
        //scope.row.module === 'BASIC INFO' ? 'primary' : 'success'

        if(moduletype=='BASIC INFO')
        {
          return 'primary';
        }

        else if(moduletype=='ID UPDATE')
        {
          return 'success';
        }

        else if(moduletype=='FAM UPDATE')
        {
          return 'warning';
        }

         else if(moduletype=='VEHICLE UPDATE')
        {
          return 'info';
        }
      },

      checkSelected(row){
        
        let x = [row]
       
          x.forEach(rows => {
            this.$refs.multipleTable.toggleRowSelection(rows);
          });
        



      },

       checkSelectedFam(row)
       {
          let x = [row]
       
          x.forEach(rows => {
            this.$refs.multipleTable.toggleRowSelection(rows);
          });
        
       },

       checkSelectedVehicle(row)
       {
          let x = [row]
       
          x.forEach(rows => {
            this.$refs.multipleTable.toggleRowSelection(rows);
          });
        
       },


       checkSelectedID(row){
        
        let x = [row]
       
          x.forEach(rows => {
            this.$refs.multipleTable.toggleRowSelection(rows);
          });
        


      },


      hitMeView(row)
      {
        this.dataPass = row;
        console.log(row);
        switch(row.module)
          {
            case "ID UPDATE":
            this.showIDModal = true; break;
            case "BASIC INFO":
            this.showModal = true; break;
            case "FAM UPDATE":
            this.showFamModal = true; break;
            case "VEHICLE UPDATE":
            this.showVehicleModal = true; break;
          }
      },

      goSort()
      {
      //  alert(this.filterText);
        this.visible2 = false;

        this.approvalList = this.forApproval.filter(data => !this.filterText || data.fullname.toLowerCase().includes(this.filterText.toLowerCase()))
      },

      saveClicked()
      {
        //console.log(this.multipleSelection)
      if(this.multipleSelection.length<1)
      {
         new Noty({
                            theme: 'mint',
                            type: 'error' ,
                            layout: 'topRight',
                            text: 'Selection is Empty',
                            timeout: 2500
                        }).show();

        return 0;
      }

      let vm = this

         Swal({
                title: 'Information Approval Confirmation',
                text: "Are you sure you want to approve selected updates? This action cannot be undone.",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: 'Proceed',
                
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
                    let data = new FormData()

                  // console.log(this.branchForm);
                    data.set('approvedData', JSON.stringify(this.multipleSelection));

                    axios.post(this.$baseUrl+'/umidheader/approve-update-personal', data).then((result)=>{
                        let res = result.data;
                        console.log("from update", res);
                        if(res.status == 'saved')
                        {
                          new Noty({
                                              theme: 'mint',
                                              type: 'success' ,
                                              layout: 'topRight',
                                              text: 'Selected Updates have been successfully Approved.',
                                              timeout: 2500,
                                              callbacks:{
                                               
                                                  onClose: (() => {
                                                      location.reload()

                                                        })
                                              }
                                          }).show();
                        }

                    }).catch(function(error){

                         new Noty({
                            theme: 'mint',
                            type: 'error' ,
                            layout: 'topRight',
                            text: error.message,
                            timeout: 2500
                        }).show();
                    });

                }


            })
      
      
      
      
      },

       disapproveClicked()
      {
        //console.log(this.multipleSelection)

         if(this.multipleSelection.length<1)
          {
            new Noty({
                                theme: 'mint',
                                type: 'error' ,
                                layout: 'topRight',
                                text: 'Selection is Empty',
                                timeout: 2500
                            }).show();

            return 0;
          }

      let vm = this

         Swal({
                title: 'Information Approval Confirmation',
                text: "Are you sure you want to DISAPPROVE selected updates? This action cannot be undone.",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: 'Proceed',
                
  			//	confirmButtonClass: 'btn btn-success',
                focusConfirm: false,
                focusCancel: false,
                cancelButtonText: 'Cancel',
  				cancelButtonClass: 'btn',
                reverseButtons: true,
             //   background: '#fff',
                width: '400px',
                padding: 0
            }).then((willProceed)=>{
                if(willProceed.value)
                {
                    let data = new FormData()

                  // console.log(this.branchForm);
                    data.set('approvedData', JSON.stringify(this.multipleSelection));

                    axios.post(this.$baseUrl+'/umidheader/disapprove-update-personal', data).then((result)=>{
                        let res = result.data;

                        if(res.status == 'saved')
                        {
                          new Noty({
                                              theme: 'mint',
                                              type: 'warning' ,
                                              layout: 'topRight',
                                              text: 'Selected Updates have been successfully Disapproved.',
                                              timeout: 2500,
                                              callbacks:{
                                               
                                                  onClose: (() => {
                                                      location.reload()

                                                        })
                                              }
                                          }).show();
                        }

                    }).catch(function(error){

                         new Noty({
                            theme: 'mint',
                            type: 'error' ,
                            layout: 'topRight',
                            text: error.message,
                            timeout: 2500
                        }).show();
                    });

                }


            })
      
      
      
      
      },

      handleSelectionChange(val)
      {
        this.multipleSelection = val;

      }

  }
}
</script>
