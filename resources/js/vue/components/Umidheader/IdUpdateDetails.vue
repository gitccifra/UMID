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
                        <div class="box box-primary">
                            <div class="box-header with-border">
                            <h3 class="box-title">Current ID</h3>
                            </div> <!-- /.box-header -->
                            <div class="box-body">
                                 <el-alert v-if="updatedState.length<2"
                                    title="The ID update is a new one therefore no previous ID Data is shown."
                                    type="success"
                                    show-icon>
                                </el-alert>

                                <el-table 
                                    :data="updatedState"
                                    style="width: 100%">
                                    <el-table-column
                                        label="ID Number"
                                        width="180"
                                       >
                                       <template slot-scope="scope">
                                                   <p v-if="scope.row.IDNumber==updatedState[0].IDNumber">{{scope.row.IDNumber}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.IDNumber}}</el-tag>
                                          </template> 
                                    </el-table-column>
                                    <el-table-column
                                        label="is Lifetime?"
                                        width="180"
                                        >
                                        <template slot-scope="scope">
                                                   <p v-if="scope.row.IsLifeTime==updatedState[0].IsLifeTime">{{scope.row.IsLifeTime == 1 ? 'YES' : 'NO'}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.IsLifeTime == 1 ? 'YES' : 'NO'}}</el-tag>
                                          </template> 
                                    </el-table-column>
                                    <el-table-column
                                        label="Date Issued"
                                        width="180"
                                        >
                                        <template slot-scope="scope">
                                                   <p v-if="scope.row.DateIssued==updatedState[0].DateIssued">{{scope.row.DateIssued}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.DateIssued}}</el-tag>
                                          </template> 
                                    </el-table-column>
                                     <el-table-column
                                        label="Date Expiry"
                                        width="180"
                                        >
                                        <template slot-scope="scope">
                                                   <p v-if="scope.row.DateExpiry==updatedState[0].DateExpiry">{{scope.row.DateExpiry}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.DateExpiry}}</el-tag>
                                          </template> 
                                    </el-table-column>
                                    <el-table-column
                                        label="Is Used?"
                                        width="180"
                                       >
                                        <template slot-scope="scope">
                                                   <p v-if="scope.row.IsUsed==updatedState[0].IsUsed">{{scope.row.IsUsed == 1 ? 'YES' : 'NO'}}</p>
                                                   <el-tag v-else type="warning">{{scope.row.IsUsed == 1 ? 'YES' : 'NO'}}</el-tag>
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

                        axios.post(this.$baseUrl+'/umidheader/get-id-for-update', data).then((result) => {
                                let res = result.data
                                let type = ""
                                let message = ""
                            
                                
                                this.updatedState.push(res.currentData)
                                this.updatedState.push(res.updatedData)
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