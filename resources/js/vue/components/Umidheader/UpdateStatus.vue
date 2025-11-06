<template>
    <el-dialog  :visible.sync="dialogVisible"  width="45%" top = "20px" @close="closeModal">     
       <h5 slot="title"><i class="el-icon-info"></i> Request for Membership Deactivation inx {{$activeBranch}} branch {{myForm.branch_code}}</h5>
       <div class = "row">
           <div class = "col-md-12">

        <el-form :model="myForm" :rules="myrule" ref="myForm" position="top">
            <el-form-item label="Option" prop="transaction_type" ref="transaction_type">
				<el-select v-model="myForm.transaction_type" filterable placeholder="Select">
                    <el-option
                        v-for="item in deactOptions" :key="item" :label="item" :value="item">
                    </el-option>
				</el-select>
			</el-form-item>

            <el-form-item label="Reason" prop="remarks" ref="remarks">
				<el-input type="text" v-model="myForm.remarks" style="width:300px;"></el-input>
			</el-form-item>
        </el-form>

        <div class="box-footer">
                    <el-button type="primary" @click="saveUpdate()" round>Submit</el-button>
                    <el-button @click="dialogVisible = false" round>Cancel</el-button>
        </div>
           </div>
            

       </div>
    </el-dialog>
</template>


<style lang="scss">
  	@import '../../assets/member.scss';
  	@import '~noty/src/noty.scss';

</style>

<script>
    window.noty = require('noty');
    import axios from 'axios'
    import Noty from 'noty'
    import {dialogComponent} from '../../mixins/dialogComponent.js'
    import Swal from 'sweetalert2'
    import _ from 'lodash'


export default {
    props: ['deactStatus', 'baseUrl', 'tranForm'],

    data: function () {
        return {
           
           
            dialogVisible   : true,
            deactOptions: this.deactStatus,
            homeUrl: this.baseUrl,
            myForm: _.cloneDeep(this.tranForm),
            myrule: {
                transaction_type:[
                    {required: true, message: 'Deactivation Type is required', trigger: 'change'}
                ],
                remarks:[
                    {required: true, message: 'Purpose is required', trigger: 'blur'}
                ],
            },
        }
    },


    methods: {


        saveUpdate()
        {
            Swal({
                title: 'Deactivation of Membership',
                text: "Are you sure you want to deactivate this Member from this branch? This action cannot be undone.",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: 'Proceed',
               
  				confirmButtonClass: 'btn btn-info',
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
                        this.$refs['myForm'].validate((valid)=>{
                            if(valid)
                            {
                               const backgroundloading = this.$loading({
                                    lock: true,
                                    text: 'Please wait... This may take a while.',
                                    spinner: 'el-icon-loading',
                                    background: 'rgba(0, 0, 0, 0.7)'
                                });

                              let data = new FormData()
                              data.set('forapproval', JSON.stringify(this.myForm))
                              let vm = this

                              this.$API.Loan.performSaveUpdate(data, this.baseUrl)
                              .then((result)=>{
                                  let res = result.data
                                 if(res.status=='okay')
                                 {
                                        new Noty({
                                        theme: 'mint',
                                        type: 'success' ,
                                        layout: 'topRight',
                                        text: 'Request successfully created.',
                                        timeout: 2500,
                                    }).show();

                                    this.dialogVisible = false;
                                 }

                                 else
                                 {
                                   
                                     
                                     if(Object.keys(res.error).length > 0){
                                            Object.keys(res.error).forEach(function(key) {
                                  
                                              vm.$refs[key].validateMessage = res.error[key][0]
                                              vm.$refs[key].validateState = "error"
                                            
                                      });
                                      }
                                 }
                                
                                  console.log("i have returned paps", res.error)
                                  backgroundloading.close();
                                 

                              })
                              .catch(err=>{
                                  backgroundloading.close();
                                  console.log(err.message)
                              })
                            }

                            else return false;
                        })
                    }
            })
        }


    },

      mixins: [dialogComponent],
}
</script>
