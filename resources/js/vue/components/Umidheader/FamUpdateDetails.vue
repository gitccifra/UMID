<template>
    <el-dialog v-loading = "isGettingData"  :visible.sync="dialogVisible"  width="85%" top = "20px" @close="closeModal"> 
             <h5 slot="title"><i class="el-icon-info"></i> {{model.module}} of {{model.fullname}} | Details</h5>
            
            <el-row>
                <el-col :span="4">
                    <dl>
                                <dt>Updated by</dt>
                                <dd>Harold Calio</dd> <hr/>
                                <dt>Date Updated</dt>
                                <dd>9/11/2001</dd>
                                
                    </dl>
                    <el-row>
                         <el-button @click="handleEdit"  type="success" icon="el-icon-check" circle></el-button>
                         <el-button type="danger" icon="el-icon-delete" circle></el-button>
                    </el-row>
                </el-col>

                <el-col :span="20">
                    
                    <el-row>

                            <div class="box box-success">
                                <div class="box-header with-border">
                                <h3 class="box-title">Updated Family Data</h3>
                                </div> <!-- /.box-header -->
                                <div class="box-body">
                                    <el-alert
                                        v-if="updatedState.length<2"
                                        title="This Family member is new! therefore no previous data can be shown."
                                        type="success"
                                        show-icon>
                                    </el-alert>

                                    <el-table 
                                    :data="updatedState"
                                    style="width: 100%">
                                    <el-table-column
                                        label="Firstname"
                                        width="180"
                                       >
                                       <template slot-scope="scope">
                                                   <p v-if="scope.row.DepFirstName==updatedState[0].DepFirstName">{{scope.row.DepFirstName}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.DepFirstName}}</el-tag>
                                          </template> 
                                    </el-table-column>
                                    <el-table-column
                                        label="Middlename"
                                        width="180"
                                        >
                                        <template slot-scope="scope">
                                                   <p v-if="scope.row.DepMiddleName==updatedState[0].DepMiddleName">{{scope.row.DepMiddleName}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.DepMiddleName}}</el-tag>
                                          </template> 
                                    </el-table-column>
                                    <el-table-column
                                        label="Lastname"
                                        width="180"
                                        >
                                        <template slot-scope="scope">
                                                   <p v-if="scope.row.DepLastName==updatedState[0].DepLastName">{{scope.row.DepLastName}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.DepLastName}}</el-tag>
                                          </template> 
                                    </el-table-column>
                                     <el-table-column
                                        label="Civil Status"
                                        width="180"
                                        >
                                        <template slot-scope="scope">
                                                   <p v-if="scope.row.civilstatus==updatedState[0].civilstatus">{{scope.row.civilstatus}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.civilstatus}}</el-tag>
                                          </template> 
                                    </el-table-column>
                                    <el-table-column
                                        label="Relationship"
                                        width="180"
                                       >
                                        <template slot-scope="scope">
                                                   <p v-if="scope.row.Relationship==updatedState[0].Relationship">{{scope.row.Relationship}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.Relationship}}</el-tag>
                                          </template>                                       
                                    </el-table-column>
                                    <el-table-column
                                        label="Gender"
                                        width="180"
                                        >
                                        <template slot-scope="scope">
                                                   <p v-if="scope.row.Gender==updatedState[0].Gender">{{scope.row.Gender}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.Gender}}</el-tag>
                                          </template>
                                    </el-table-column>
                                    <el-table-column
                                        label="Birthdate"
                                        width="180"
                                       >
                                       <template slot-scope="scope">
                                                   <p v-if="scope.row.Birthdate==updatedState[0].Birthdate">{{scope.row.Birthdate}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.Birthdate}}</el-tag>
                                          </template>
                                    </el-table-column>
                                     <el-table-column
                                        label="Beneficiary?"
                                        width="180"
                                        >
                                        <template slot-scope="scope">
                                                   <p v-if="scope.row.IsBeneficiary==updatedState[0].IsBeneficiary">{{scope.row.IsBeneficiary}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.IsBeneficiary}}</el-tag>
                                          </template>
                                    </el-table-column>
                                    <el-table-column
                                        label="Dependent?"
                                        width="180"
                                       >
                                       <template slot-scope="scope">
                                                   <p v-if="scope.row.IsDependent==updatedState[0].IsDependent">{{scope.row.IsDependent}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.IsDependent}}</el-tag>
                                          </template>
                                    </el-table-column>
                                    <el-table-column
                                        label="Guardian?"
                                        width="180"
                                        >
                                        <template slot-scope="scope">
                      
                                                   <p v-if="scope.row.IsGuardian==updatedState[0].IsGuardian">{{scope.row.IsGuardian}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.IsGuardian}}</el-tag>
                                          </template>
                                    </el-table-column>
                                     <el-table-column
                                        label="Deceased?"
                                        width="180"
                                       >

                                        <template slot-scope="scope">
                      
                                                   <p v-if="scope.row.isdeceased==updatedState[0].isdeceased">{{scope.row.isdeceased}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.isdeceased}}</el-tag>
                                          </template>

                                    </el-table-column>
                                     <el-table-column
                                        label="Contact Details"
                                        width="180"
                                        >
                                         <template slot-scope="scope">
                      
                                                   <p v-if="scope.row.ContactDetails==updatedState[0].ContactDetails">{{scope.row.ContactDetails}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.ContactDetails}}</el-tag>
                                          </template>
                                    </el-table-column>
                                </el-table>
                                </div> <!-- /.box-body -->
                        
                            </div>
                            
                    </el-row>
                </el-col>

            </el-row>
    </el-dialog>
</template>

<style lang="scss">
    @import '../../assets/member.scss';
    @import '../../assets/site.scss';
  	@import '~noty/src/noty.scss';
</style>

<script>
     import {dialogComponent} from '../../mixins/dialogComponent.js'
     import axios from 'axios'

     export default {


        props: ['model'],
        data: function(){
            return  {
                
                dialogVisible: true,
                currentState: [],
                updatedState: [],

                isGettingData : true,
                tabPosition: 'left',
            }
        },

        created()
    {
        this.getUpdatedData()
    },

        methods:{

                getUpdatedData()
                {
                    let infoParam = {umid: this.model.umid, id: this.model.id}
                    let data = new FormData()
                        data.set('typedata', JSON.stringify(infoParam))

                        axios.post(this.$baseUrl+'/umidheader/get-fam-for-update', data).then((result) => {
                                let res = result.data
                                let type = ""
                                let message = ""
                               // console.log(res.currentData)
                               // console.log()
                                if(Object.keys(res.currentData).length>=1)
                                this.updatedState.push(res.currentData);
                                this.updatedState.push(res.updatedData)
                              //  this.currentState = [res.currentData]
                              //  this.updatedState = [res.updatedData]
                                this.isGettingData = false
                                
                              
                            }).catch(function (error) {
                                console.log(error);
                                if(error.response.status == 403)
                                    location.reload()
                            })
                },

                 handleEdit(){
                        
                        this.$emit('select', this.model)
                        this.dialogVisible = false
                }

        },



        mixins: [dialogComponent], 
    }

</script>