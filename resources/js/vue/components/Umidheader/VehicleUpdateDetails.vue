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
                                        <h3 class="box-title">Updated Vehicle Data</h3>
                            </div> <!-- /.box-header -->
                                <div class="box-body">
                                        <el-alert
                                            v-if="updatedState.length<2"
                                            title="This Vehicle is new! therefore no previous data can be shown."
                                            type="success"
                                            show-icon>
                                       </el-alert>
                                    

                                       <el-table 
                                            :data="updatedState"
                                            style="width: 100%">
                                            <el-table-column
                                                label="Vehicle Type"
                                                width="180"
                                            >
                                            <template slot-scope="scope">
                                                        <p v-if="scope.row.VEHICLE_TYPE==updatedState[0].VEHICLE_TYPE">{{scope.row.VEHICLE_TYPE}}</p>
                                                        <el-tag v-else type="warning">{{scope.row.VEHICLE_TYPE}}</el-tag>
                                                </template> 
                                            </el-table-column>

                                            <el-table-column
                                                label="Plate No."
                                                width="180"
                                            >
                                            <template slot-scope="scope">
                                                        <p v-if="scope.row.PLATE_NUMBER==updatedState[0].PLATE_NUMBER">{{scope.row.PLATE_NUMBER}}</p>
                                                        <el-tag v-else type="warning">{{scope.row.PLATE_NUMBER}}</el-tag>
                                                </template> 
                                            </el-table-column>

                                            <el-table-column
                                                label="Is Used?"
                                                width="180"
                                            >
                                            <template slot-scope="scope">
                                                        <p v-if="scope.row.IS_ACTIVE==updatedState[0].IS_ACTIVE">{{scope.row.IS_ACTIVE}}</p>
                                                        <el-tag v-else type="warning">{{scope.row.IS_ACTIVE}}</el-tag>
                                                </template> 
                                            </el-table-column>

                                    </el-table>
                                </div>
                            </div>
                        </el-row>
                 </el-col>
            </el-row>
    </el-dialog>
</template>


<script>

     import {dialogComponent} from '../../mixins/dialogComponent.js'
     import axios from 'axios'


     export default {
        props: ['model'],
        data: function(){
            return  {
                
                dialogVisible: true,
            //    currentState: [],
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

                        axios.post(this.$baseUrl+'/umidheader/get-vehicle-for-update', data).then((result) => {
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
