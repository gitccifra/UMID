<template>
    <div class="show-branch-updates">
        <div>
            <div class="box box-solid">
            <div class="box-header with-border">
              <i class="fa fa-text-width"></i>

              <h3 class="box-title">BRANCH TRANSACTION UPDATES</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                        <el-input
                         v-model="search"
                         size="mini"
                         placeholder="Type to search"
                         @blur="callMeChanged()"
                         />

                    <el-table
                            ref="multipleTable"
                            :data="tableData.filter(data => !search || data.fullname.toLowerCase().includes(search.toLowerCase()))"
                            style="width: 100%"
                            @select="handleSelectionChange"
                            @select-all="handleAllSelect"
                            row-key="id"
                            >

                         

                            <el-table-column
                            type="selection"
                            width="55">
                            </el-table-column>
                            <el-table-column
                            property="id"
                            label="Req. ID"
                            width="80"
                            >
                          
                            </el-table-column>
                            <el-table-column
                            property="fk_umid"
                            label="UMID"
                            width="110"
                            >
                            </el-table-column>
                            <el-table-column
                            property="fullname"
                            label="Member"
                            >
                            </el-table-column>
                             <el-table-column
                            property="transaction_type"
                            label="Tran. Type"
                            >
                            </el-table-column>
                            <el-table-column
                            property="date_requested"
                            label="Request Date"
                            >
                            </el-table-column>
                            <el-table-column
                            property="requested_by"
                            label="Requestor"
                            width="110"
                            >
                            </el-table-column>
                            <el-table-column
                            property="branch_code"
                            label="Affected Branch"
                            width="115"
                            >
                            </el-table-column>
                            
                            <el-table-column
                            property="remarks"
                            label="Purpose/Reason"
                            >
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
            </div>
            <!-- /.box-body -->
          </div>
        </div>

    </div>
</template>

<style lang="scss">
  	@import '../../assets/member.scss';
    @import '~noty/src/noty.scss';
    @import "~noty/src/themes/mint.scss";

</style>


<script>
  import Swal from 'sweetalert2'
  import Noty from 'noty'
  import axios from 'axios'
export default {
    props: ['forApproval'],
    data: function(){
      return {
        search: '',
        tableData: this.forApproval,
        packshet: []
      }

    },

    methods: {

        handleSelectionChange(val) {
        this.packshet = val;
      },

        handleAllSelect(val)
        {
          this.packshet = val;
        },

      callMeChanged()
      {
         if(this.packshet)
         {
             this.packshet.forEach(row => {

                    this.$refs.multipleTable.toggleRowSelection(row, true);
                });
         }
      },

      saveClicked()
      {

          if(this.packshet.length<1)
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
                    data.set('approvedData', JSON.stringify(this.packshet));

                    axios.post(this.$baseUrl+'/umidheader/approve-selected-branch-updates', data).then((result)=>{
                        let res = result.data;
                        console.log("from update", res.status);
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

                        console.log(error.message);
                    });

                }


            })
      },

      disapproveClicked()
      {

          if(this.packshet.length<1)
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
                title: 'Information Disapproval Confirmation',
                text: "Are you sure you want to approve selected updates? This action cannot be undone.",
                type: "error",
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
                    data.set('approvedData', JSON.stringify(this.packshet));

                    axios.post(this.$baseUrl+'/umidheader/disapprove-selected-branch-updates', data).then((result)=>{
                        let res = result.data;
                        console.log("from update", res.status);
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

                        console.log(error.message);
                    });

                }


            })
      }
    }

}

</script>
