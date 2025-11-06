<template>
<div class="box box-info" >
            <div class="box-header with-border">
              <h3 class="box-title">...<i class="fa fa-fw fa-pencil"></i>Editing Profile of {{this.sampleVariable.umid}}</h3>
            </div>
            <div class="box-body">



              <!--first tab-->
              <!--end of first tab-->

 <el-form :model="showvar" :rules="myrule" ref="showvar" label-width="110px" class="demo-ruleForm" >
        

                <el-tabs :tab-position="tabPosition" >
                    <el-tab-pane label="Personal">
                        <!--start of first tab -->
                         <div class="col-md-6">
                              <el-form-item label="Firstname" prop="firstname" ref="firstname">
                                <el-input type="text"  :value="showvar.firstname" @change="v => showvar.firstname = v"></el-input>
                            </el-form-item>

                            <el-form-item label="Middlename" prop="middlename" ref="middlename">
                              <el-input type="text"  :value="showvar.middlename" @change="v => showvar.middlename = v"></el-input>
                            </el-form-item>

                            <el-form-item label="Lastname" prop="lastname" ref="lastname">
                              <el-input type="text" :value="showvar.lastname" @change="v => showvar.lastname = v" ></el-input>
                            </el-form-item>

                            <el-form-item label="Ext. Name" prop="extensionname" ref="extensionname">
                              <el-input type="text" :value="showvar.extensionname" @change="v => showvar.extensionname = v"></el-input>
                            </el-form-item>

                            <el-card class="box-card custom-harold" shadow="never">
                               
                                  <span style="color:#409EFF;"><i class="fa fa-fw fa-venus"></i>Birthplace </span>
                                  <el-button  style="float: right; padding: 3px 0" @click="showModal=true;"  type="primary" round>&nbsp;Browse&nbsp;</el-button>
                                
                                
                                                      
                                <div class="text item">
                                    <el-form-item label="" prop="birthregion" ref="birthregion">
                                    </el-form-item>
                                    <el-form-item label="" prop="birthprovince" ref="birthprovince">
                                    </el-form-item>
                                    <el-form-item label="" prop="birthcity" ref="birthcity">
                                    </el-form-item>
                                     {{placeLabel.birthPlace.province}}, {{placeLabel.birthPlace.city}}, {{placeLabel.birthPlace.barangay}}
                                </div>
                                      
                            </el-card>
                            
                            <el-form-item label="Name (Birth Certificate)" prop="birthcertificate" ref="birthcertificate">
                              <el-checkbox v-model="showvar.isSame" @change="setBirthCertName()" prop="isSame" label="Set Name" name="isSame"></el-checkbox>
                              <el-input type="text" v-model="showvar.birthcertificate" value="showvar.firstname"></el-input>
                            </el-form-item> 

                            <el-row :gutter="5">
                                <el-col :span="20">
                                     <el-form-item label="Birthday" prop="birthday" ref="birthday">
                                        <el-date-picker @change="computeAge" v-model.lazy="showvar.birthday" format="MM/dd/yyyy" value-format="yyyy-MM-dd"  type="date" placeholder="Pick a date"> </el-date-picker>
                                      </el-form-item>
                                </el-col>

                                <el-col :span="4">
                                    Age: {{person_age}}
                                </el-col>
                            </el-row>

                           <el-form-item label="Country" prop="country" ref="country">
                                <el-select v-model="showvar.country" filterable placeholder="Select">
                                  <el-option
                                    v-for="item in countryList" :key="item.CountryID" :label="item.CountryName" :value="item.CountryID">
                                  </el-option>
                                </el-select>
						  	            </el-form-item>

                         </div>

                          <div class="col-md-6">
                            <el-form-item label="Religion" prop="religion" ref="religion">
                                <el-select v-model="showvar.religion" filterable placeholder="Select">
                                  <el-option
                                    v-for="item in religion" :key="item.ReligionID" :label="item.ReligionName" :value="item.ReligionID">
                                  </el-option>
                              </el-select>
						  	            </el-form-item>

                            <el-form-item label="Gender" prop="gender" ref="gender">
                                <el-select v-model="showvar.gender" filterable placeholder="Select">
                                  <el-option
                                    v-for="item in clientGender" :key="item.id" :label="item.value" :value="item.id">
                                  </el-option>
                              </el-select>
						  	            </el-form-item>

                             <el-form-item label="Nationality" prop="nationality" ref="nationality">
                                <el-select v-model="showvar.nationality" filterable placeholder="Select">
                                  <el-option
                                    v-for="item in nationality" :key="item.NationalityID" :label="item.NationalityName" :value="item.NationalityID">
                                  </el-option>
                                </el-select>
						  	              </el-form-item>

                              <el-form-item label="Educational Level" prop="educationallevel" ref="educationallevel">
                                <el-select v-model="showvar.educationallevel" filterable placeholder="Select">
                                  <el-option
                                    v-for="item in education" :key="item.CodeID" :label="item.CodeValue" :value="item.CodeID">
                                  </el-option>
                                 </el-select>
                               </el-form-item>

                               <el-form-item label="Civil Status" prop="civilstatus" ref="civilstatus">
                                <el-select v-model="showvar.civilstatus" filterable placeholder="Select">
                                  <el-option
                                    v-for="item in civilStatus" :key="item.CivilStatusID" :label="item.CivilStatusName" :value="item.CivilStatusID">
                                  </el-option>
                                 </el-select>
                               </el-form-item>

                          <!--for the mother -->
                              <el-card class="box-card custom-harold"  shadow="never">

                             
                                  <span style="color:#409EFF;"><i class="fa fa-fw fa-venus"></i>Mother's Maiden Name</span>
                           
                                
                                
                                <div class="text item">
                                  <el-form-item label="Lastname" prop="motherlastname" ref="motherlastname">
                                      <el-input type="text" :value="showvar.motherlastname" @change="v => showvar.motherlastname = v" ></el-input>
                                  </el-form-item>
                                  <el-form-item label="Firstname" prop="motherfirstname" ref="motherfirstname">
                                      <el-input type="text" :value="showvar.motherfirstname" @change="v => showvar.motherfirstname = v" ></el-input>
                                  </el-form-item>
                                  <el-form-item label="Middlename" prop="mothermiddlename" ref="mothermiddlename">
                                      <el-input type="text" :value="showvar.mothermiddlename" @change="v => showvar.mothermiddlename = v" ></el-input>
                                  </el-form-item>
                                </div>
                              </el-card>




                          </div>
                        <!--end of first tab -->

                        <el-button type="success" @click="savePersonal()">Update Profile</el-button>
                    </el-tab-pane>
                    <el-tab-pane label="Identification">
                      <!--start of second tab -->
                          
                          <div class="col-md-6">

                              <el-form-item label="ID Type" prop="idtype" ref="idtype">
                                <el-select v-model="showvar.idtype" filterable placeholder="Select">
                                  <el-option
                                    v-for="item in idtype" :key="item.CodeID" :label="item.CodeValue" :value="item.CodeID">
                                  </el-option>
                                </el-select>
						  	              </el-form-item>

                              <el-form-item label="ID No." prop="idnumber" ref="idnumber">
                                      <el-input type="text" :value="showvar.idnumber" @change="v => showvar.idnumber = v" ></el-input>
                              </el-form-item>

                              <el-form-item prop="isLifetime" ref="isLifetime">
                                      <el-checkbox v-model="showvar.isLifetime" prop="isLifetime" label="is Lifetime?" name="isLifetime"></el-checkbox>
                                      <el-checkbox v-model="showvar.isUsed" prop="isUsed" label="is Used?" name="isUsed"></el-checkbox>
                              </el-form-item>

                          </div>


                          <div class="col-md-6">
                              <el-form-item label="Date Issued" prop="DateIssued" ref="DateIssued">
                                  <el-date-picker v-model="showvar.DateIssued"  type="date" format="MM/dd/yyyy" value-format="yyyy-MM-dd" placeholder="Pick a date"> </el-date-picker>
                              </el-form-item>

                              <el-form-item label="Date Expiry" prop="DateExpiry" ref="DateExpiry">
                                  <el-date-picker v-model="showvar.DateExpiry" type="date" format="MM/dd/yyyy" value-format="yyyy-MM-dd" placeholder="Pick a date"> </el-date-picker>
                              </el-form-item>

                              
                                <div v-if="gridIdentification.isEdit">
                                   <el-button type="danger" class="pull-right" @click="clearIDFields(); gridIdentification.isEdit=false; gridIdentification.Index = null">Cancel</el-button>
                                   <el-button type="success" class="pull-right" @click="saveUpdateIdentification()">Update</el-button>
                                </div>

                                <div v-else>
                                    <el-button type="primary" class="pull-right" @click="addIdentification()">Add</el-button>
                                </div>
                          </div>

                          <div class="row">
                               <div class="col-md-12">
                                       <el-table
                                    :data="idList"
                                    stripe
                                    style="width: 100%">
                                    <el-table-column
                                      prop="idTypeDisplay"
                                      label="ID Type"
                                     >
                                     sdfsdf
                                    </el-table-column>
                                    <el-table-column
                                      prop="idNumber"
                                      label="ID Number"
                                     >
                                    </el-table-column>
                                    <el-table-column
                                      prop="isLifetime"
                                      label="is Lifetime?"
                                     >
                                    </el-table-column>
                                    <el-table-column
                                      prop="dateIssued"
                                      label="Date Issued"
                                     >
                                    </el-table-column>
                                    <el-table-column
                                      prop="dateExpiry"
                                      label="Date Expiry"
                                     >
                                    </el-table-column>
                                    <el-table-column
                                      prop="isUsed"
                                      label="is Used?"
                                     >
                                    </el-table-column>


                                    <el-table-column
                                      prop="idcount"
                                      label="Index"
                                     >
                                    </el-table-column>

                                    <el-table-column
                                      fixed="right"
                                      label="Operations"
                                      width="120">
                                      <template slot-scope="scope"  v-if="!gridIdentification.isEdit">
                                      
                                      
                                       <el-row>
                                        <el-button @click.native.prevent="updateIdentification(scope, scope.$index)" type="text" icon="el-icon-edit" size="medium"></el-button>
                                        <el-button  @click.native.prevent="deleteIDRow(scope, scope.$index)" v-if="scope.row.isNew=='YES'" type="text" icon="el-icon-delete" size="medium"></el-button>
                                        <el-button @click.native.prevent="saveInsertedID(scope.row, scope.$index)" v-if="scope.row.isNew=='YES'" type="text" icon="el-icon-share" size="medium"></el-button>
                                      </el-row>

                                        
                                      </template>
                                    </el-table-column> 
                                    
                                </el-table>

                               </div>


                          </div>








                      <!--end of second tab -->
                    </el-tab-pane>
                    <el-tab-pane label="Contacts">
                        <div class="row">
                            <div class="col-md-7">
                                    <el-card class="box-card">

                                          <div style="height:8px;" slot="header" class="clearfix">
                                            <span><i class="fa fa-fw fa-venus"></i>Contact Details</span>
                                          </div>
                                          
                                          
                                          <div class="text item">
                                                <el-form-item label="Mobile No." prop="mobileNumber" ref="mobileNumber">
                                                    <el-input type="text" :value="showvar.mobileNumber" @change="v => showvar.mobileNumber = v"  placeholder="09123456789"></el-input>
                                                </el-form-item>
                                                <el-form-item label="Home Phone No." prop="homeNumber" ref="homeNumber">
                                                    <el-input type="text" :value="showvar.homeNumber" @change="v => showvar.homeNumber = v"  placeholder="216-2204"></el-input>
                                                </el-form-item>
                                                <el-form-item label="Office Phone No." prop="officeNumber" ref="officeNumber">
                                                    <el-input type="text" :value="showvar.officeNumber" @change="v => showvar.officeNumber = v" placeholder="216-2205"></el-input>
                                                </el-form-item>
                                                <el-form-item label="Email" prop="email" ref="email">
                                                    <el-input type="text" :value="showvar.email" @change="v => showvar.email = v" placeholder="john@doe.com"></el-input>
                                                </el-form-item>


                                          </div>
                                    </el-card>
                              </div>

                              <div class="col-md-5">
                                      <el-card class="box-card">
                                          <div style="height:8px;" slot="header" class="clearfix">
                                            <span><i class="fa fa-fw fa-venus"></i>Abroad</span>
                                          </div>
                                          
                                          
                                          <div class="text item">
                                                    <el-form-item label="Home" prop="homeAbroad" ref="homeAbroad">
                                                        <el-input type="text" :value="showvar.homeAbroad" @change="v => showvar.homeAbroad = v"  placeholder="09123456789"></el-input>
                                                    </el-form-item>
                                                    <el-form-item label="Cellphone" prop="mobileAbroad" ref="mobileAbroad">
                                                        <el-input type="text" :value="showvar.mobileAbroad" @change="v => showvar.mobileAbroad = v"  placeholder="09123456789"></el-input>
                                                    </el-form-item>
                                                    <el-form-item label="Business (Direct Line)" prop="businessDirect" ref="businessDirect">
                                                        <el-input type="text" :value="showvar.businessDirect" @change="v => showvar.businessDirect = v"  placeholder="09123456789"></el-input>
                                                    </el-form-item>
                                                    <el-form-item label="Business (Trunk Line)" prop="businessTrunk" ref="businessTrunk">
                                                        <el-input type="text" :value="showvar.businessTrunk" @change="v => showvar.businessTrunk = v"  placeholder="09123456789"></el-input>
                                                    </el-form-item>
                                          </div>
                                    </el-card>

                              </div>
                  


                          
                        </div>
                    </el-tab-pane>
                    <el-tab-pane label="Address">
                          <div class="col-md-4">
                                  <el-card class="box-card">
                                      <div slot="header" class="clearfix">
                                        <span>Permanent Home Address</span>                                        
                                      </div>
                                      <div>
                                      
                                            <el-form-item label="Unit/Rm No. Flr" prop="roomNo" ref="roomNo">
                                                        <el-input type="text" :value="showvar.roomNo" @change="v => showvar.roomNo = v" ></el-input>
                                            </el-form-item>
                                            <el-form-item label="Building Name" prop="bldgName" ref="bldgName">
                                                        <el-input type="text" :value="showvar.bldgName" @change="v => showvar.bldgName = v" ></el-input>
                                            </el-form-item>
                                            <el-form-item label="Lot/Blk. Phase" prop="phase" ref="phase">
                                                        <el-input type="text" :value="showvar.phase" @change="v => showvar.phase = v" ></el-input>
                                            </el-form-item>
                                            <el-form-item label="House No." prop="houseNo" ref="houseNo">
                                                        <el-input type="text" :value="showvar.houseNo" @change="v => showvar.houseNo = v" ></el-input>
                                            </el-form-item>
                                            <el-form-item label="Purok/St." prop="Purok" ref="Purok">
                                                        <el-input type="text" :value="showvar.Purok" @change="v => showvar.Purok = v" ></el-input>
                                            </el-form-item>
                                            <el-form-item label="Subdivision" prop="subdivision" ref="subdivision">
                                                        <el-input type="text" :value="showvar.subdivision" @change="v => showvar.subdivision = v" ></el-input>
                                            </el-form-item>

                                            <el-form-item label="" prop="" ref="">
                                                       <el-button  style="float: right; padding: 3px 0" @click="showModalPermanentAddress=true;" type="primary" round>&nbsp;Brgy Lookup&nbsp;</el-button>
                                            </el-form-item>
                                            
                                            <el-card class="box-card custom-harold">
                                                        <span style="color:#409EFF;"><i class="fa fa-fw fa-venus"></i>Brgy. Address</span>


                                                        <div class="text item">
                                                            {{placeLabel.permanentPlace.province}}, {{placeLabel.permanentPlace.city}}, {{placeLabel.permanentPlace.barangay}}
                                                        </div>
                                            </el-card>

                                            <el-form-item label="Date Occupied" prop="addressDateOccupied" ref="addressDateOccupied">
                                                <el-date-picker v-model="showvar.addressDateOccupied" type="date" format="MM/dd/yyyy" value-format="yyyy-MM-dd" placeholder="Pick a date"> </el-date-picker>
                                            </el-form-item>
                                            <el-form-item label="Zip Code" prop="addressZipCode" ref="addressZipCode">
                                                        <el-input type="text" :value="showvar.addressZipCode" @change="v => showvar.addressZipCode = v" ></el-input>
                                            </el-form-item>

                                      </div>
                                    </el-card>

                          </div>

                          <div class="col-md-4">
                                    <el-card class="box-card">
                                      <div slot="header" class="clearfix">
                                        <el-tooltip content="toggle checkbox if same w/Permanent" placement="bottom" effect="light">
                                            <el-checkbox @change="checkboxToggle()" v-model="showvar.isSameAddress" prop="isSameAddress" label="Present Home Address" name="isSameAddress"></el-checkbox>
                                        </el-tooltip>                                    
                                      </div>
                                      <div class="text item">
                                            <el-form-item label="Unit/Rm No. Flr" prop="p_roomNo" ref="p_roomNo">
                                                        <el-input type="text" :value="showvar.p_roomNo" @change="v => showvar.p_roomNo = v" ></el-input>
                                            </el-form-item>
                                            <el-form-item label="Building Name" prop="p_bldgname" ref="p_bldgnxaame">
                                                        <el-input type="text" :value="showvar.p_bldgname" @change="v => showvar.p_bldgname = v" ></el-input>
                                            </el-form-item>
                                            <el-form-item label="Lot/Blk. Phase" prop="p_phase" ref="p_phase">
                                                        <el-input type="text" :value="showvar.p_phase" @change="v => showvar.p_phase = v" ></el-input>
                                            </el-form-item>
                                            <el-form-item label="House No." prop="p_houseNo" ref="p_houseNo">
                                                        <el-input type="text" :value="showvar.p_houseNo" @change="v => showvar.p_houseNo = v"></el-input>
                                            </el-form-item>
                                            <el-form-item label="Purok/St." prop="p_Purok" ref="p_Purok">
                                                        <el-input type="text" :value="showvar.p_Purok" @change="v => showvar.p_Purok = v"></el-input>
                                            </el-form-item>
                                            <el-form-item label="Subdivision" prop="p_subdivision" ref="p_subdivision">
                                                        <el-input type="text" :value="showvar.p_subdivision" @change="v => showvar.p_subdivision = v"></el-input>
                                            </el-form-item>

                                            <el-form-item label="" prop="" ref="">
                                                       <el-button  style="float: right; padding: 3px 0" @click="showModalPresentAddress=true;" type="primary" round>&nbsp;Brgy Lookup&nbsp;</el-button>
                                            </el-form-item>
                                            
                                            <el-card class="box-card custom-harold">
                                                          <span style="color:#409EFF;">Brgy. Address</span>
                                                         
                                                        
                                                        

                                                        <div class="text item">
                                                           {{placeLabel.presentPlace.province}}, {{placeLabel.presentPlace.city}}, {{placeLabel.presentPlace.barangay}}
                                                        </div>
                                            </el-card>

                                            <el-form-item label="Date Occupied" prop="p_addressDateOccupied" ref="p_addressDateOccupied">
                                                <el-date-picker v-model="showvar.p_addressDateOccupied" type="date" format="MM/dd/yyyy" value-format="yyyy-MM-dd" placeholder="Pick a date"> </el-date-picker>
                                            </el-form-item>
                                            <el-form-item label="Zip Code" prop="p_addressZipcode" ref="p_addressZipcode">
                                                        <el-input type="text" v-model="showvar.p_addressZipcode"></el-input>
                                            </el-form-item>

            

                                      </div>
                                    </el-card>
                          </div>

                          <div class="col-md-4">
                                <el-form-item label="Preferred Mailing Address" prop="preferredMailing" ref="preferredMailing">
                                      <el-radio v-model="showvar.preferredMailing" label="1">Permanent</el-radio>
                                      <el-radio v-model="showvar.preferredMailing" label="2">Present</el-radio>
                                      <el-radio v-model="showvar.preferredMailing" label="3">Employer/Business</el-radio>
                                 </el-form-item>


                                 <el-form-item label="Residence Type" prop="residenceType" ref="residenceType">
                                      <el-select v-model="showvar.residenceType" filterable placeholder="Select">
                                        <el-option
                                          v-for="item in residenceType" :key="item.ResidenceTypeID" :label="item.ResidenceDesc" :value="item.ResidenceTypeID">
                                        </el-option>
                                      </el-select>
						  	                 </el-form-item>

                                
                            
                          </div>
                      
                    </el-tab-pane>
                    <el-tab-pane label="Employment">
                          <div class="col-md-6">
                                  <el-card class="box-card">
                                      <div slot="header" class="clearfix">
                                        <span>Employment</span>                                   
                                      </div>
                                      <div class="text item">
                                            <el-form-item label="Employer" prop="employer" ref="employer">
                                                        <el-input type="text" :value="showvar.employer" @change="v => showvar.employer = v"></el-input>
                                            </el-form-item>

                                            <el-form-item label="Salary Type" prop="salaryType" ref="salaryType">
                                                  <el-select v-model="showvar.salaryType" filterable placeholder="Select">
                                                    <el-option
                                                      v-for="item in salaryType" :key="item.SalaryTypeSecID" :label="item.SalaryTypeSecName" :value="item.SalaryTypeSecID">
                                                    </el-option>
                                                  </el-select>
                                            </el-form-item>

                                            <el-form-item label="Position" prop="position" ref="position">
                                                  <el-select v-model="showvar.position" filterable placeholder="Select">
                                                    <el-option
                                                      v-for="item in employeePosition" :key="item.OccupationType" :label="item.OccupationName" :value="item.OccupationType">
                                                    </el-option>
                                                  </el-select>
                                            </el-form-item>
                                             <el-form-item label="Other Position" prop="otherPosition" ref="otherPosition">
                                                        <el-input type="text" :value="showvar.otherPosition" @change="v => showvar.otherPosition = v"></el-input>
                                            </el-form-item>
                                            <el-form-item label="Segment" prop="segment" ref="segment">
                                                  <el-select v-model="showvar.segment" filterable placeholder="Select">
                                                    <el-option
                                                      v-for="item in segmentType" :key="item.SegmentIDType" :label="item.SegmentName" :value="item.SegmentIDType">
                                                    </el-option>
                                                  </el-select>
                                            </el-form-item>
                                          
                                            <el-row>
                                                <el-col :span="12">
                                                    <el-form-item label="Date Hired" prop="dateHired" ref="dateHired">
                                                        <el-date-picker v-model="showvar.dateHired" type="date" format="MM/dd/yyyy" value-format="yyyy-MM-dd" placeholder="Pick a date"> </el-date-picker>
                                                    </el-form-item>
                                                </el-col>
                                                <el-col :span="12" class="second-spans">
                                                    <el-form-item label="Regularization" prop="regularization" ref="regularization">
                                                        <el-date-picker v-model="showvar.regularization" type="date" format="MM/dd/yyyy" value-format="yyyy-MM-dd" placeholder="Pick a date"> </el-date-picker>
                                                    </el-form-item>
                                                </el-col>
                                            </el-row>

                                                
                                            
                                         
                                                
                                        
                                            <el-form-item label="Address" prop="addressEmployer" ref="addressEmployer">
                                                        <el-input type="text" :value="showvar.addressEmployer" @change="v => showvar.addressEmployer = v"></el-input>
                                            </el-form-item>
                                            <el-form-item label="Contact No." prop="contactNoEmployer" ref="contactNoEmployer">
                                                        <el-input type="text" :value="showvar.contactNoEmployer" @change="v => showvar.contactNoEmployer = v"></el-input>
                                            </el-form-item>

                                            <el-row>
                                                  <el-col :span="12">
                                                        <el-form-item label="PSIC" prop="PSIC" ref="PSIC">
                                                              <el-input type="textarea" :rows="3" v-bind:value="psiclabel"  :disabled="true"></el-input>
                                                              <el-button  style="float: right; margin-top:5px;" @click="showModalPsic=true;" type="primary" round>&nbsp;Browse&nbsp;</el-button>
                                                        </el-form-item>
                                                  </el-col>
                                                  <el-col :span="12" class="second-spans">
                                                      <el-form-item label="PSOC" prop="PSOC" ref="PSOC">
                                                              <el-input type="textarea" :rows="3" v-bind:value="psoclabel" :disabled="true"></el-input> 
                                                              <el-button  style="float: right; margin-top:5px;" @click="showModalPsoc=true;" type="primary" round>&nbsp;Browse&nbsp;</el-button>
                                                      </el-form-item>
                                                  </el-col>

                                            </el-row>


                                             <el-card class="custom-harold" shadow="hover">
                                                <span style="color:#409EFF;"><i class="fa fa-fw fa-venus"></i>Type of Work (OFW)</span>

                                                <div class="text item">
                                                        <el-row>
                                                            <el-col :span="12">
                                                                <el-form-item label="Land-Based" prop="landBased" ref="landBased">
                                                                    <el-select v-model="showvar.landBased" filterable placeholder="Select">
                                                                      <el-option
                                                                        v-for="item in countryList" :key="item.CountryID" :label="item.CountryName" :value="item.CountryID">
                                                                      </el-option>
                                                                    </el-select>
                                                                </el-form-item>
                                                            </el-col>
                                                            <el-col :span="12" class="second-spans">
                                                                <el-form-item label="Sea-Based" prop="seaBased" ref="seaBased">
                                                                    <el-select v-model="showvar.seaBased" filterable placeholder="Select">
                                                                      <el-option
                                                                        v-for="item in countryList" :key="item.CountryID" :label="item.CountryName" :value="item.CountryID">
                                                                      </el-option>
                                                                    </el-select>
                                                                </el-form-item>
                                                            </el-col>
                                                        </el-row>

                                                </div>

                                              </el-card>


                                      </div>
                                  </el-card>
                          </div>

                          <div class="col-md-6">
                                  <el-card class="box-card" style="margin-bottom:20px;">
                                      <div slot="header" class="clearfix">
                                        <span>Business</span>                                   
                                      </div>
                                      <div class="text item">
                                            <el-form-item label="Name" prop="businessName" ref="businessName">
                                                        <el-input type="text" :value="showvar.businessName" @change="v => showvar.businessName = v"></el-input>
                                            </el-form-item>
                                            <el-form-item label="Date Started" prop="businessDateStart" ref="businessDateStart">
                                                        <el-date-picker v-model="showvar.businessDateStart" type="date" format="MM/dd/yyyy" value-format="yyyy-MM-dd" placeholder="Pick a date"> </el-date-picker>
                                            </el-form-item>
                                            <el-form-item label="Address" prop="businessAddress" ref="businessAddress">
                                                        <el-input type="text" :value="showvar.businessAddress" @change="v => showvar.businessAddress = v" ></el-input>
                                            </el-form-item> 
                                            <el-form-item label="Business Type" prop="businessType" ref="businessType">
                                                      <el-select v-model="showvar.businessType" filterable placeholder="Select">
                                                           <el-option
                                                               v-for="item in businessType" :key="item.CodeID" :label="item.CodeValue" :value="item.CodeID">
                                                          </el-option>
                                                      </el-select>
                                            </el-form-item>
                                            <el-form-item label="Contact No." prop="businessContactNo" ref="businessContactNo">
                                                        <el-input type="text" :value="showvar.businessContactNo" @change="v => showvar.businessContactNo = v" ></el-input>
                                            </el-form-item>
                                      </div>
                                  </el-card>
                                  
                                  <el-form-item label="Income Bracket" prop="incomeBracket" ref="incomeBracket">
                                                      <el-select v-model="showvar.incomeBracket" filterable placeholder="Select">
                                                           <el-option
                                                               v-for="item in incomeBracket" :key="item.IncomeBracketID" :label="item.IncomeBracketName" :value="item.IncomeBracketID">
                                                          </el-option>
                                                      </el-select>        
                                  </el-form-item>
                                  <el-form-item label="Occupation Status" prop="occupationStatus" ref="occupationStatus">
                                                      <el-select v-model="showvar.occupationStatus" filterable placeholder="Select">
                                                           <el-option
                                                               v-for="item in occupationStatus" :key="item.CodeID" :label="item.CodeValue" :value="item.CodeID">
                                                          </el-option>
                                                      </el-select>        
                                  </el-form-item>
                                  <el-form-item label="Income Source" prop="sourceIncome" ref="sourceIncome">
                                                      <el-select v-model="showvar.sourceIncome" filterable placeholder="Select">
                                                           <el-option
                                                               v-for="item in incomeSource" :key="item.SourceIncomeID" :label="item.SourceOfIncomeName" :value="item.SourceIncomeID">
                                                          </el-option>
                                                      </el-select>        
                                  </el-form-item>

                          </div>



                    </el-tab-pane>
                    <el-tab-pane label="Family Affiliates">

                          <div class="col-md-6">
                                <el-form-item label="Firstname" prop="DepFirstName" ref="DepFirstName">
                                    <el-input type="text" :value="showvar.DepFirstName" @change="v => showvar.DepFirstName = v" ></el-input>
                                </el-form-item> 
                                <el-form-item label="Middlename" prop="DepMiddleName" ref="DepMiddleName">
                                    <el-input type="text" :value="showvar.DepMiddleName" @change="v => showvar.DepMiddleName = v" ></el-input>
                                </el-form-item> 
                                <el-form-item label="Lastname" prop="DepLastName" ref="DepLastName">
                                    <el-input type="text" :value="showvar.DepLastName" @change="v => showvar.DepLastName = v" ></el-input>
                                </el-form-item> 

                                <el-form-item label="Civil Status" prop="Depcivilstatus" ref="Depcivilstatus">
                                <el-select v-model="showvar.Depcivilstatus" filterable placeholder="Select">
                                  <el-option
                                    v-for="item in civilStatus" :key="item.CivilStatusID" :label="item.CivilStatusName" :value="item.CivilStatusID">
                                  </el-option>
                                 </el-select>
                               </el-form-item>


                               <el-form-item label="Relationship" prop="Relationship" ref="Relationship">
                                <el-select v-model="showvar.Relationship" filterable placeholder="Select">
                                  <el-option
                                    v-for="item in relationship" :key="item.CodeID" :label="item.CodeValue" :value="item.CodeID">
                                  </el-option>
                                 </el-select>
                               </el-form-item>

                          </div>

                          <div class="col-md-6">
                                <el-form-item label="Gender" prop="DepGender" ref="DepGender">
                                    <el-select v-model="showvar.DepGender" filterable placeholder="Select">
                                      <el-option
                                        v-for="item in clientGender" :key="item.id" :label="item.value" :value="item.id">
                                      </el-option>
                                  </el-select>
                                </el-form-item>

                                <el-form-item label="Birth Date" prop="DepBirthDate" ref="DepBirthDate">
                                    <el-date-picker v-model="showvar.DepBirthDate"  type="date" format="MM/dd/yyyy" value-format="yyyy-MM-dd" placeholder="Pick a date"> </el-date-picker>
                                </el-form-item>
                                <el-form-item label="Contact No." prop="DepContact" ref="DepContact">
                                    <el-input type="text" :value="showvar.DepContact" @change="v => showvar.DepContact = v"></el-input>
                                </el-form-item> 

                                <el-row>
                                    <el-col :span="5">
                                          <el-form-item prop="IsBeneficiary" ref="IsBeneficiary">
                                                  <el-checkbox v-model="showvar.IsBeneficiary" prop="IsBeneficiary" label="is Beneficiary?" name="IsBeneficiary"></el-checkbox>
                                          </el-form-item>
                                    </el-col>
                                    <el-col :span="5" class="second-spans">
                                          <el-form-item prop="IsDependent" ref="IsDependent">
                                                  <el-checkbox v-model="showvar.IsDependent" prop="IsDependent" label="is Dependent?" name="IsDependent"></el-checkbox>
                                          </el-form-item>
                                    </el-col>
                                    <el-col :span="5" class="second-spans">
                                          <el-form-item prop="IsGuardian" ref="IsGuardian">
                                                  <el-checkbox v-model="showvar.IsGuardian" prop="IsGuardian" label="is Guardian?" name="IsGuardian"></el-checkbox>
                                          </el-form-item>
                                    </el-col>
                                    <el-col :span="5" class="second-spans">
                                          <el-form-item prop="isDeceased" ref="isDeceased">
                                                  <el-checkbox v-model="showvar.isDeceased" prop="isDeceased" label="is Deceased?" name="isDeceased"></el-checkbox>
                                          </el-form-item>
                                    </el-col>
                                </el-row>
                          <el-button type="primary" class="pull-left"  @click="showModalDepLink = true;">Browse</el-button>
                          
                          
                          
                                <div v-if="gridFamily.isEdit">
                                   <el-button type="danger" class="pull-right" @click="clearFamilyFields(); gridFamily.isEdit=false; gridFamily.Index = null">Cancel</el-button>
                                   <el-button type="success" class="pull-right" @click="saveUpdateFamily()">Update</el-button>
                                </div>

                                <div v-else>
                                    <el-button type="primary" class="pull-right" @click="addFamilyMember()">Add</el-button>
                                </div>
                          
                          
                          
                          
                          </div>

                          <div class="row">
                              <div class="col-md-12">
                                      <el-table
                                          :data="familyMember"
                                          style="width: 100%">
                                          <el-table-column
                                            prop="RelationshipLabel"
                                            label="Relationship"
                                            width="120">
                                          </el-table-column>
                                          <el-table-column
                                            prop="DepLastName"
                                            label="Lastname"
                                            width="150">
                                          </el-table-column>
                                          <el-table-column
                                            prop="DepFirstName"
                                            label="Firstname"
                                            width="150">
                                          </el-table-column>
                                          <el-table-column
                                            prop="DepMiddleName"
                                            label="Middlename"
                                            width="150">
                                          </el-table-column>
                                          <el-table-column
                                            prop="DepBirthDate"
                                            label="Birthdate"
                                            width="100">
                                          </el-table-column>
                                          <el-table-column
                                            prop="DepContact"
                                            label="Contact"
                                            width="120">
                                          </el-table-column>
                                          <el-table-column
                                            prop="DepGenderLabel"
                                            label="Gender"
                                            width="120">
                                          </el-table-column>
                                          <el-table-column
                                            prop="IsBeneficiary"
                                            label="Beneficiary?"
                                            width="100">
                                          </el-table-column>
                                          <el-table-column
                                            prop="IsDependent"
                                            label="Dependent?"
                                            width="100">
                                          </el-table-column>
                                          <el-table-column
                                            prop="IsGuardian"
                                            label="is Guardian?"
                                            width="100">
                                          </el-table-column>
                                          <el-table-column
                                            prop="DepcivilstatusLabel"
                                            label="Civil Status"
                                            width="100">
                                          </el-table-column>
                                          <el-table-column
                                            prop="isDeceased"
                                            label="is Deceased?"
                                            width="100">
                                          </el-table-column>

                                          <el-table-column
                                            fixed="right"
                                            label="Operations"
                                            width="120">
                                            <template slot-scope="scope" v-if="!gridFamily.isEdit">
                                             
                                              <el-row>
                                                <el-button @click.native.prevent="updateFamilylist(scope.row, scope.$index)"  type="text" icon="el-icon-edit" size="medium"></el-button>
                                                <el-button  @click.native.prevent="deleteFamilyRow(scope.row, scope.$index)" v-if="scope.row.isNewFam=='YES'" type="text" icon="el-icon-delete" size="medium"></el-button>
                                                <el-button @click.native.prevent="saveInsertedFam(scope.row, scope.$index)" v-if="scope.row.isNewFam=='YES'" type="text" icon="el-icon-share" size="medium"></el-button>
                                              </el-row>
                                            
                                            
                                            
                                            </template>
                                          </el-table-column>
                                        </el-table>

                              </div>
                          </div>

                    </el-tab-pane>
                    <el-tab-pane label="Vehicle Ownership">

                          <div class="col-md-4">
                              <el-form-item label="Vehicle Type" prop="vehicleType" ref="vehicleType">
                                            <el-select v-model="showvar.vehicleType" filterable placeholder="Select">
                                              <el-option
                                                v-for="item in vehicleType" :key="item.ID" :label="item.VEHICLE_TYPE_DESC" :value="item.ID">
                                              </el-option>
                                          </el-select>
                              </el-form-item>

                          </div>
                          <div class="col-md-4">
                              <el-form-item label="Plate No." prop="plateNo" ref="plateNo">
                                  <el-input type="text" :value="showvar.plateNo" @change="v => showvar.plateNo = v" ></el-input>
                               </el-form-item> 
                            
                          </div>
                          <div class="col-md-4">
                               <el-form-item prop="vehicleIsUsed" ref="vehicleIsUsed">
                                                  <el-checkbox v-model="showvar.vehicleIsUsed" prop="vehicleIsUsed" label="is Used?" name="vehicleIsUsed"></el-checkbox>
                                </el-form-item>

                                <div v-if="gridVehicle.isEdit">
                                   <el-button type="danger" class="pull-right" @click="clearVehicleFields(); gridVehicle.isEdit=false; gridVehicle.Index = null">Cancel</el-button>
                                   <el-button type="success" class="pull-right" @click="saveUpdateVehicle()">Update</el-button>
                                </div>

                                <div v-else>
                                    <el-button type="primary" class="pull-right" @click="addVehicleType()">Add</el-button>
                                </div>
                          </div>

                          <div class="row">
                              <div class="col-md-2">

                              </div>

                              <div class="col-md-8">
                                      <el-table
                                          :data="vehicleMember"
                                          style="width: 100%">
                                          <el-table-column
                                            prop="vehicleTypeLabel"
                                            label="Vehicle Type"
                                            >
                                          </el-table-column>
                                          <el-table-column
                                            prop="plateNo"
                                            label="Plate No."
                                            >
                                          </el-table-column>
                                          <el-table-column
                                            prop="vehicleIsUsedLabel"
                                            label="Is Used?"
                                            >
                                          </el-table-column>

                                          <el-table-column
                                            label="Operations"
                                            >
                                            <template slot-scope="scope" v-if="!gridVehicle.isEdit">
                                              <el-row>
                                                <el-button @click.native.prevent="updateVehicle(scope.row, scope.$index)" type="text" icon="el-icon-edit" size="medium"></el-button>
                                                <el-button  @click.native.prevent="deleteVehicleRow(scope.row, scope.$index)" v-if="scope.row.isNewVehicle=='YES'" type="text" icon="el-icon-delete" size="medium"></el-button>
                                                <el-button @click.native.prevent="saveInsertedVehicle(scope.row, scope.$index)" v-if="scope.row.isNewVehicle=='YES'" type="text" icon="el-icon-share" size="medium"></el-button>
                                              </el-row>

                                            </template>
                                          </el-table-column>
                                        </el-table>
                              </div>

                              <div class="col-md-2">
                                
                              </div>

                          </div>
                      


                    </el-tab-pane>
                </el-tabs>

              
              </el-form>

              

            </div>
            
           

        <get-location :base-url="homeUrl" @select="populateField" v-if = "showModal"  @close = "showModal = false">
        

        </get-location>

        <get-location :base-url="homeUrl" @select="populateFieldPresentAddress" v-if = "showModalPresentAddress"  @close = "showModalPresentAddress = false">
        

        </get-location>

        <get-location :base-url="homeUrl" @select="populateFieldPermanentAddress" v-if = "showModalPermanentAddress"  @close = "showModalPermanentAddress = false">
        

        </get-location>

        <get-psoc :info-type="psicval" @select="populatePSIC" v-if = "showModalPsic"  @close = "showModalPsic = false">
        

        </get-psoc>

         <get-psoc :info-type="psocval" @select="populatePSOC" v-if = "showModalPsoc"  @close = "showModalPsoc = false">
        

        </get-psoc>

        <select-dependent @select="populateDependent" v-if = "showModalDepLink"  @close = "showModalDepLink = false">

        </select-dependent>

           
     </div>
</template>

<style lang="scss">
    @import '../../assets/member.scss';
    @import '../../assets/site.scss';
    @import '~noty/src/noty.scss';
    @import "~noty/src/themes/mint.scss";


</style>


<script>
window.noty = require('noty');
    import axios from 'axios'
    import Noty from 'noty'
    import Multiselect from 'vue-multiselect'
    import DatePicker from 'vue2-datepicker'
    import VueTimepicker from 'vue2-timepicker'
    import {Tabs, Tab} from 'vue-tabs-component'
    import Swal from 'sweetalert2'
    import merge from 'lodash/merge'




export default {
    props: [  
    'baseUrl', 'iddata', 'famlist', 'vehiclelist', 'sampleVariable', 'religion', 'nationality', 'education', 'idtype', 'residenceType', 'clientGroup', 'clientAddress', 'salaryType', 'employeePosition', 'segmentType', 'countryList', 'businessType', 'incomeBracket', 'occupationStatus',
    'incomeSource', 'civilStatus', 'vehicleType', 'memIdentification', 'memFamily', 'memVehicle', 'relationship'
    ],
    
    data: function () {


      let gender = [{id: "0", value: 'MALE'},
                    {id: "1", value: 'FEMALE'},
                    {id: "2", value: '-'},
                    ];

       
      
      let idDetails = [];

      return {
               homeUrl: this.baseUrl,
               showvar: merge(this.sampleVariable, this.memIdentification, this.memFamily, this.memVehicle),
               psicval: "PSIC",
               psocval: "PSOC",
               psiclabel: this.sampleVariable.psiclabel,
               psoclabel: this.sampleVariable.psoclabel,
               tabPosition: "top",
               loading: true,
               formloading: true,
               clientGender: gender,
               clientEducation: this.education,
               showModal:false,
               person_age: 0,
               showModalPresentAddress: false,
               showModalPermanentAddress: false,
               showModalPsic: false,
               showModalPsoc: false,
               showModalDepLink: false,
               placeLabel:{
                      birthPlace:
                          {region: this.sampleVariable.birthregionlabel,
                          province: this.sampleVariable.birthprovincelabel,
                          city: this.sampleVariable.birthcitylabel,
                          barangay: this.sampleVariable.birthbarangaylabel
                          },
                      presentPlace:
                        {region: this.sampleVariable.presregionlabel,
                         province: this.sampleVariable.presprovincelabel,
                         city: this.sampleVariable.prescitylabel,
                         barangay: this.sampleVariable.presbarangaylabel
                        },
                      permanentPlace:
                        { region: this.sampleVariable.permregionlabel,
                          province: this.sampleVariable.permprovincelabel,
                          city: this.sampleVariable.permcitylabel,
                          barangay: this.sampleVariable.permbarangaylabel
                        },

                    

               },

               idList: this.iddata,
               idIndex: this.iddata.length + 1,
               familyIndex: 0,
               familyMember: this.famlist,
               civilstatusList: this.civilStatus,
               vehicleMember: this.vehiclelist,
               myrule: {},
               gridIdentification: {
                 isEdit: false,
                 Index: null, //position in array row
                 rowVal: null, //position in INSERTED row (use this in validating repeated id type)
                 
               },
               gridFamily: {
                 isEdit: false,
                 Index: null,
                 rowVal: null,
               },
               gridVehicle: {
                 isEdit: false,
                 Index: null,
                 rowVal: null,
               }
       
             }
    },


    created () { 

      this.myrule = {
        firstname: [{required: true, message: "Firstname is required", trigger: 'blur'}],
        lastname: [{required: true, message: "Lastname is required", trigger: 'blur'}],
        birthday: [{required: true, message: "Date of birth is required", trigger: 'blur'}],
        country: [{required: true, message: "Country is required", trigger: 'change'}],
        nationality: [{required: true, message: "Nationality is required", trigger: 'change'}],
        gender: [{required: true, message: "Gender is required", trigger: 'change'}],
        email: [{ type: 'email', message: 'Please input correct email address', trigger: 'blur'}],
        motherlastname: [{ required: true, message: 'Lastname is required', trigger: 'blur'}],
        motherfirstname: [{ required: true, message: 'Mother Firstname is required', trigger: 'blur'}],
        birthcertificate: [{ required: true, message: 'Birth Cert. is required', trigger: 'blur'}],
        birthregion: [{ required: true, message: 'Birth Region is required', trigger: 'blur'}],
        birthprovince: [{ required: true, message: 'Birth Province is required', trigger: 'blur'}],
        birthcity: [{ required: true, message: 'Birth City is required', trigger: 'blur'}],
        educationallevel: [{ required: true, message: 'Educational Level is required', trigger: 'blur'}],
        religion: [{ required: true, message: 'Religion is required', trigger: 'change'}],
        civilstatus: [{ required: true, message: 'Civil Status is required', trigger: 'change'}],
        addressRegion: [{ required: true, message: 'Region is required', trigger: 'blur'}],
        addressProvince: [{ required: true, message: 'Province is required', trigger: 'blur'}],
        preferredMailing: [{ required: true, message: 'Preferred Mailing is required', trigger: 'change'}],
      //  addressBarangay: [{ required: true, message: 'Barangay is required', trigger: 'blur'}],
        addressCity: [{ required: true, message: 'City is required', trigger: 'blur'}],
        addressDateOccupied: [{ required: true, message: 'Date Occupied is required', trigger: 'blur'}],
        p_addressRegion: [{ required: true, message: 'Present Add. Region is required', trigger: 'blur'}],
        p_addressProvince: [{ required: true, message: 'Present Add. Province is required', trigger: 'blur'}],
       // p_addressBarangay: [{ required: true, message: 'Present Add. Region is required', trigger: 'blur'}],
        p_addressCity: [{ required: true, message: 'Present Add. City is required', trigger: 'blur'}],
        residenceType: [{ required: true, message: 'Residence Type is required', trigger: 'change'}],
        p_addressDateOccupied: [{ required: true, message: 'Date Occupied is required', trigger: 'blur'}],
      //  employer: [{ required: true, message: 'Employer is required', trigger: 'blur'}],
      //  addressEmployer: [{ required: true, message: 'Employer Addr. is required', trigger: 'blur'}],
       // businessName: [{ required: true, message: 'Business Name is required', trigger: 'blur'}],
       // businessAddress: [{ required: true, message: 'Business Addr. is required', trigger: 'blur'}],
       // mothermiddlename: [{ required: true, message: 'Middlename is required', trigger: 'blur'}],

      }

      this.computeAge(this.showvar.birthday);


      window.addEventListener("beforeunload", function (event) {
  // Cancel the event as stated by the standard.
  event.preventDefault();
  // Chrome requires returnValue to be set.
  event.returnValue = '';
});
    },

    methods: {

      updateIdentification(params, rowIndex)
      {

        this.gridIdentification.isEdit = true;
        this.gridIdentification.Index = rowIndex;
        this.gridIdentification.rowVal = params.row.idcount;

        this.showvar.idtype = params.row.idType
        this.showvar.idnumber = params.row.idNumber
        this.showvar.isLifetime = params.row.isLifetime == 'YES' ? true : false;
        this.showvar.DateIssued = params.row.dateIssued
        this.showvar.DateExpiry = params.row.dateExpiry
        this.showvar.isUsed = params.row.isUsed == 'YES' ? true : false;
        this.showvar.IndexId = params.row.IndexId
        this.showvar.isNew = params.row.isNew

        window.scrollTo(0, 0);
      

      },


      computeAge(valx)
      {
        var day = moment(valx);
        var now = moment();
        this.person_age = now.diff(day, 'years')
      },


      updateVehicle(params, rowIndex)
      {
     
        this.gridVehicle.isEdit = true
        this.gridVehicle.Index = rowIndex
        this.showvar.vehicleType = params.vehicleType
        this.showvar.plateNo = params.plateNo
        this.showvar.vehicleIsUsed = params.vehicleIsUsedLabel == 'YES' ? true : false
        this.showvar.ID = params.ID
        this.showvar.isNewVehicle = params.isNewVehicle
        window.scrollTo(0, 0);
      },


      updateFamilylist(params, rowIndex)
      {
        this.showvar.DepLastName = params.DepLastName
        this.showvar.DepFirstName = params.DepFirstName
        this.showvar.DepMiddleName = params.DepMiddleName
        this.showvar.Relationship = params.Relationship
        this.showvar.DepGender = params.DepGender
        this.showvar.DepBirthDate = params.DepBirthDate
        this.showvar.IsBeneficiary = params.IsBeneficiary == 'YES' ? true : false;
        this.showvar.IsDependent = params.IsDependent == 'YES' ? true : false;
        this.showvar.IsGuardian = params.IsGuardian == 'YES' ? true : false;
        this.showvar.depUMID = params.depUMID;
        this.showvar.Depcivilstatus = params.Depcivilstatus
        this.showvar.isDeceased = params.isDeceased == 'YES' ? true : false;
        this.showvar.DepContact = params.DepContact
        this.showvar.DependentsID = params.DependentsID
        this.showvar.isNewFam = params.isNewFam
        this.gridFamily.isEdit = true
        this.gridFamily.Index = rowIndex

        window.scrollTo(0, 0);
      },

      saveUpdateFamily()
      {

        let newFam = {
                        DepLastName: this.showvar.DepLastName,
                        DepFirstName: this.showvar.DepFirstName,
                        DepMiddleName: this.showvar.DepMiddleName,
                        DepGender: this.showvar.DepGender,
                        depUMID: this.showvar.depUMID,
                        DepBirthDate: moment(this.showvar.DepBirthDate).format('YYYY-MM-DD'),
                        IsBeneficiary: this.showvar.IsBeneficiary ? 'YES' : 'NO', 
                        IsDependent: this.showvar.IsDependent ? 'YES' : 'NO',
                        IsGuardian: this.showvar.IsGuardian ? 'YES' : 'NO', 
                        DepContact: this.showvar.DepContact,
                        Depcivilstatus: this.showvar.Depcivilstatus,
                        isDeceased: this.showvar.isDeceased ? 'YES' : 'NO',
                        Relationship: this.showvar.Relationship,
                        isNewFam: this.showvar.isNewFam,
                        DependentsID: this.showvar.DependentsID,
                        DepGenderLabel: this.clientGender.find(x=>x.id == this.showvar.DepGender).value,
                        RelationshipLabel: this.relationship.find(x=>x.CodeID == this.showvar.Relationship).CodeValue, 
                        DepcivilstatusLabel: this.civilStatus.find(x=>x.CivilStatusID == this.showvar.Depcivilstatus).CivilStatusName

                      }



        if(this.showvar.isNewFam=='YES')
        {
          
          
                    this.familyMember.splice(this.gridFamily.Index, 1, newFam)
                    this.gridFamily.isEdit = false;
                    this.clearFamilyFields();

        }

        else
        {
          //begin here
        Swal({
                title: 'ID INFORMATION UPDATE',
                text: "You are about to save changes you made for Identification. Proceed?",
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
                if (willProceed.value) {
                    //start
                      let consoldata = {famdetails: newFam, umid: this.sampleVariable.umid}        
                      let data = new FormData()
                      data.set('famdata', JSON.stringify(consoldata))

                      axios.post(this.homeUrl+'/umidheader/update-family', data).then((result)=>{
                      let res = result.data;
                      console.log(res);

                       if(res.status=='bad')
                          {
                             let detail = res.error;
                             let errmsg = "";
                            if(Object.keys(detail).length > 0){
                               Object.keys(detail).forEach(function(key) {
                                  errmsg = errmsg + detail[key][0] + "\n";
                                                  
                              });
                            }


                                 alert(errmsg);
                           }

                         else
                           {
                                          new Noty({
                                          theme: 'mint',
                                          type: 'success' ,
                                          layout: 'topRight',
                                          text: 'Successfully updated. Update is waiting for Approval',
                                          timeout: 2500
                                        }).show();

                                     this.familyMember.splice(this.gridFamily.Index, 1, newFam)
                                     
                           }
                      

                    }).catch(function(error){
                        console.log(error.message)
                       
                    });

                    
                    this.gridFamily.isEdit = false;
                    this.clearFamilyFields();
                }

                  //end of start
                })
        //end begin here


        }

         

      },


      saveUpdateVehicle()
      {

        let newVehicle = {
          vehicleType: this.showvar.vehicleType,
          vehicleTypeLabel: this.vehicleType.find(x=>x.ID == this.showvar.vehicleType).VEHICLE_TYPE_DESC,
          plateNo: this.showvar.plateNo,
          vehicleIsUsed: this.showvar.vehicleIsUsed,
          vehicleIsUsedLabel: this.showvar.vehicleIsUsed ? 'YES' : 'NO',
          isNewVehicle: this.showvar.isNewVehicle,
          ID: this.showvar.ID
        }


        if(this.showvar.isNewVehicle == 'NO')
        {
           //begin here
        Swal({
                title: 'VEHICLE INFORMATION UPDATE',
                text: "You are about to save changes you made for the Vehicle. Proceed?",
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
                if (willProceed.value) {
                    //start

                      let consoldata = {vehicledetails: newVehicle, umid: this.sampleVariable.umid}        
                      let data = new FormData()
                      data.set('vehicledata', JSON.stringify(consoldata))

                      axios.post(this.homeUrl+'/umidheader/update-vehicle', data).then((result)=>{
                      let res = result.data;
                      
                      if(res.status=='bad')
                        {
                             let detail = res.error;
                             let errmsg = "";
                            if(Object.keys(detail).length > 0){
                               Object.keys(detail).forEach(function(key) {
                                  errmsg = errmsg + detail[key][0] + "\n";
                                                  
                              });
                            }


                                 alert(errmsg);
                          }

                         else
                           {
                                          new Noty({
                                          theme: 'mint',
                                          type: 'success' ,
                                          layout: 'topRight',
                                          text: 'Successfully updated. Update is waiting for Approval',
                                          timeout: 2500
                                        }).show();

                                    this.vehicleMember.splice(this.gridVehicle.Index, 1, newVehicle)
                                     
                           }
                      

                    }).catch(function(error){
                        alert(error.message)
                       
                    });

                    
                    this.clearVehicleFields()
                    this.gridVehicle.isEdit = false
                }

                  //end of start
                })
        //end begin here
        }


        else
        {
          this.vehicleMember.splice(this.gridVehicle.Index, 1, newVehicle)
          this.clearVehicleFields()
          this.gridVehicle.isEdit = false
        }


      },


       saveInsertedVehicle(params, rowIndex)
      {
   
        Swal({
                title: 'VEHICLE INFORMATION SAVING',
                text: "You are about to add new Vehicle. Proceed?",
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

                      let consoldata = {vehicledetails: params, umid: this.sampleVariable.umid}        
                      let data = new FormData()
                      data.set('vehicledata', JSON.stringify(consoldata))
                     
                      axios.post(this.homeUrl+'/umidheader/update-vehicle', data).then((result)=>{
                      let res = result.data;
                      console.log(res);
                      let newVehicle = {
                          vehicleType: params.vehicleType,
                          vehicleTypeLabel: this.vehicleType.find(x=>x.ID == params.vehicleType).VEHICLE_TYPE_DESC,
                          plateNo: params.plateNo,
                          vehicleIsUsed: params.vehicleIsUsed,
                          vehicleIsUsedLabel: params.vehicleIsUsed ? 'YES' : 'NO',
                          isNewVehicle: '-',
                          ID: this.showvar.ID
                        }
                      
                       this.vehicleMember.splice(rowIndex, 1, newVehicle)
                  
                     
                      

                    }).catch(function(error){
                        console.log(error.message)
                       
                    });

                }
            });

      },


      checkboxToggle()
      {
        if(this.showvar.isSameAddress)
        {
          this.showvar.p_roomNo = this.showvar.roomNo
          this.showvar.p_bldgname = this.showvar.bldgName
          this.showvar.p_phase = this.showvar.phase
          this.showvar.p_houseNo = this.showvar.houseNo
          this.showvar.p_Purok = this.showvar.Purok
          this.showvar.p_subdivision = this.showvar.subdivision

          this.showvar.p_addressRegion = this.showvar.addressRegion;
          this.showvar.p_addressProvince = this.showvar.addressProvince;
          this.showvar.p_addressCity = this.showvar.addressCity;
          this.showvar.p_addressBarangay = this.showvar.addressBarangay;  
          this.placeLabel.presentPlace.barangay =  this.placeLabel.permanentPlace.barangay;
          this.placeLabel.presentPlace.city = this.placeLabel.permanentPlace.city;
          this.placeLabel.presentPlace.province = this.placeLabel.permanentPlace.province;
          this.placeLabel.presentPlace.region = this.placeLabel.permanentPlace.region;  

          this.showvar.p_addressDateOccupied = this.showvar.addressDateOccupied;
          this.showvar.p_addressZipcode = this.showvar.addressZipCode;


        }

        else
        {
          this.showvar.p_roomNo = ""
          this.showvar.p_bldgname = ""
          this.showvar.p_phase = ""
          this.showvar.p_houseNo = ""
          this.showvar.p_Purok = ""
          this.showvar.p_subdivision = ""

          this.showvar.p_addressRegion = "";
          this.showvar.p_addressProvince = "";
          this.showvar.p_addressCity = "";
          this.showvar.p_addressBarangay = "";
          this.placeLabel.presentPlace.barangay =  "";
          this.placeLabel.presentPlace.city = "";
          this.placeLabel.presentPlace.province = "";
          this.placeLabel.presentPlace.region = "";

          this.showvar.p_addressDateOccupied = "";
          this.showvar.p_addressZipcode = "";

        }

      },


      saveInsertedFam(params, rowIndex)
      {
   
        Swal({
                title: 'DEPENDENTS INFORMATION SAVING',
                text: "You are about to add new Dependents. Proceed?",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: 'Proceed',
               
  				confirmButtonClass: 'btn btn-info',
                focusConfirm: true,
              
                cancelButtonText: 'Cancel',
  				cancelButtonClass: 'btn',
                reverseButtons: true,
                background: '#fff',
                width: '400px',
                padding: 0
            }).then((willProceed)=>{
                if(willProceed.value)
                {

                      const backgroundloading = this.$loading({
                        lock: true,
                        text: 'Please wait.. This may take a while.',
                        spinner: 'el-icon-loading',
                        background: 'rgba(0, 0, 0, 0.7)'
                      });


                      let consoldata = {famdetails: params, umid: this.sampleVariable.umid}        
                      let data = new FormData()
                      data.set('famdata', JSON.stringify(consoldata))
                     
                      axios.post(this.homeUrl+'/umidheader/insert-family', data).then((result)=>{
                      let res = result.data;
             
                      backgroundloading.close();
                     if(res.status=='okay')
                     {
                        let newFam = {
                        DepLastName: params.DepLastName,
                        DepFirstName: params.DepFirstName,
                        DepMiddleName: params.DepMiddleName,
                        DepGender: params.DepGender,
                        DepGenderLabel: this.clientGender.find(x=>x.id == params.DepGender).value,
                        depUMID: params.depUMID,
                        DepBirthDate: moment(params.DepBirthDate).format('YYYY-MM-DD'),
                        IsBeneficiary: params.IsBeneficiary =='YES' ? 'YES' : 'NO', 
                        IsDependent: params.IsDependent =='YES'  ? 'YES' : 'NO',
                        IsGuardian: params.IsGuardian =='YES'  ? 'YES' : 'NO', 
                        DepContact: params.DepContact,
                        Depcivilstatus: params.Depcivilstatus,
                        isDeceased: params.isDeceased  =='YES'  ? 'YES' : 'NO',
                        Relationship: params.Relationship,
                        isNew: '-',
                        DependentsID: 0,
                        RelationshipLabel: this.relationship.find(x=>x.CodeID == params.Relationship).CodeValue, 
                        DepcivilstatusLabel: this.civilStatus.find(x=>x.CivilStatusID == params.Depcivilstatus).CivilStatusName

                      }
                      
                      this.familyMember.splice(rowIndex, 1, newFam) 

                        new Noty({
                          theme: 'mint',
                          type: 'success' ,
                          layout: 'topRight',
                          text: 'Family succesfully added for approval.',
                          timeout: 2500
                        }).show();


                     }

                     else
                     {
                        new Noty({
                        theme: 'mint',
                        type: 'error' ,
                        layout: 'topRight',
                        text: 'Something went wrong.',
                        timeout: 2500
                    }).show();
                     }
                     
                      

                    }).catch(function(error){
                        console.log(error.message)
                       
                    });

                }
            });

      },


      saveInsertedID(params, rowIndex)
      {
   
        Swal({
                title: 'ID INFORMATION SAVING',
                text: "You are about to save changes you made for Identification. Proceed?",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: 'Proceed',
               
  				confirmButtonClass: 'btn btn-info',
                focusConfirm: true,
                cancelButtonText: 'Cancel',
  				cancelButtonClass: 'btn',
                reverseButtons: true,
                background: '#fff',
                width: '400px',
                padding: 0
            }).then((willProceed)=>{
                if(willProceed.value)
                {
                      const backgroundloading = this.$loading({
                        lock: true,
                        text: 'Please wait.. This may take a while.',
                        spinner: 'el-icon-loading',
                        background: 'rgba(0, 0, 0, 0.7)'
                      });

                      let consoldata = {iddetails: params, umid: this.sampleVariable.umid}        
                      let data = new FormData()
                      data.set('iddata', JSON.stringify(consoldata))

                      axios.post(this.homeUrl+'/umidheader/insert-identification', data).then((result)=>{
                      let res = result.data;
                      backgroundloading.close();
                     

                      if(res.status=='saved')
                      {
                          let newval = {idType: params.idType, idNumber: params.idNumber, isLifetime: params.isLifetime,
                                                      dateIssued: moment(params.dateIssued).format('YYYY-MM-DD'), dateExpiry: moment(params.dateExpiry).format('YYYY-MM-DD'), isUsed: params.isUsed,
                                                      idTypeDisplay: params.idTypeDisplay, idcount: params.idcount, IndexId: 0, isNew: '-'
                          };   
                          
                          this.idList.splice(rowIndex, 1, newval)

                            new Noty({
                            theme: 'mint',
                            type: 'success' ,
                            layout: 'topRight',
                            text: 'ID Successfully Added for Update',
                            timeout: 2500
                        }).show();
                      }

                      else
                      {
                        let err_response = res.error.approval;
                        let errmsg = "<b>Ooops! Errors found. Kindlys fix.</b><br/><br/>";
                         
                         if(Object.keys(err_response).length > 0){
                                        Object.keys(err_response).forEach(function(key) {
                                          errmsg = errmsg + err_response[key] + "<br/>";
                                         
                         });
                         }

                            new Noty({
                            theme: 'mint',
                            type: 'error' ,
                            layout: 'topRight',
                            text: errmsg,
                            timeout: 2500
                        }).show();
                      }

                    }).catch(function(error){
                        backgroundloading.close();
                        console.log(error.message)
                       
                    });

                }
            });

      },

      saveUpdateIdentification()
      {

         //start
                    let filterkey = this.showvar.idtype
                    let tempoindex = this.gridIdentification.rowVal
                    let arrCount =  this.idList.filter(function (row) {
                            return row.idType == filterkey && row.idcount != tempoindex
                            
                        });
               

                
                if(!this.showvar.idtype || !this.showvar.idnumber || !this.showvar.DateIssued)
                {
                 
                      new Noty({
                        theme: 'mint',
                        type: 'error' ,
                        layout: 'topRight',
                        text: 'Please fill in all necessary fields.',
                        timeout: 2500
                    }).show();
                }

                else if(!this.showvar.isLifetime && this.showvar.DateExpiry==null)
                {
                      new Noty({
                            theme: 'mint',
                            type: 'error' ,
                            layout: 'topRight',
                            text: 'Please provide date Expiry.',
                            timeout: 2500
                        }).show();
                }

                else if(!this.showvar.isLifetime && moment(this.showvar.DateIssued)>=moment(this.showvar.DateExpiry))
                {
                  new Noty({
                            theme: 'mint',
                            type: 'error' ,
                            layout: 'topRight',
                            text: 'Date Expiry cannot be greater than Date Issued.',
                            timeout: 2500
                        }).show();
                }

                //VALIDATE IF MULTIPLE ENTRY
                else if(arrCount.length>=1)
                {
                    new Noty({
                        theme: 'mint',
                        type: 'error' ,
                        layout: 'topRight',
                        text: 'Multiple ID of the same Type.',
                        timeout: 2500
                    }).show();
                }
                



                else
                {
                    if(this.showvar.isNew=='YES')
                      {
                        let newval = {IndexId: this.showvar.IndexId, idType: this.showvar.idtype, idNumber: this.showvar.idnumber, isLifetime: this.showvar.isLifetime ? 'YES' : 'NO',
                                              dateIssued: moment(this.showvar.DateIssued).format('YYYY-MM-DD'), dateExpiry: moment(this.showvar.DateExpiry).format('YYYY-MM-DD'), isUsed: this.showvar.isUsed ? 'YES' : 'NO',
                                              idTypeDisplay: this.idtype.find(x=>x.CodeID == this.showvar.idtype).CodeValue, idcount: tempoindex, isNew: 'YES'
                                              };
                        
                        this.idList.splice(this.gridIdentification.Index, 1, newval)
                                this.clearIDFields();
                                this.gridIdentification.isEdit = false;

                      }

                      else
                      {
                        Swal({
                              title: 'ID INFORMATION UPDATE',
                              text: "You are about to save changes you made for Identification. Proceed?",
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
                              if (willProceed.value) {
                                
                                  const backgroundloading = this.$loading({
                                      lock: true,
                                      text: 'Please wait.. This may take a while.',
                                      spinner: 'el-icon-loading',
                                      background: 'rgba(0, 0, 0, 0.7)'
                                    });

                                let newval = {IndexId: this.showvar.IndexId, idType: this.showvar.idtype, idNumber: this.showvar.idnumber, isLifetime: this.showvar.isLifetime ? 'YES' : 'NO',
                                              dateIssued: moment(this.showvar.DateIssued).format('YYYY-MM-DD'), dateExpiry: moment(this.showvar.DateExpiry).format('YYYY-MM-DD'), isUsed: this.showvar.isUsed ? 'YES' : 'NO',
                                              idTypeDisplay: this.idtype.find(x=>x.CodeID == this.showvar.idtype).CodeValue, idcount: tempoindex, isNew: 'NO'
                                              };

                                    let consoldata = {iddetails: newval, umid: this.sampleVariable.umid}        
                                    let data = new FormData()
                                    data.set('iddata', JSON.stringify(consoldata))

                                    axios.post(this.homeUrl+'/umidheader/update-identification', data).then((result)=>{
                                    let res = result.data;
                                    backgroundloading.close();
                                    
                                    console.log("id update",res);
                                    if(res.status=='bad')
                                    {
                                       let detail = res.error;
                                       let errmsg = "";
                                         if(Object.keys(detail).length > 0){
                                                Object.keys(detail).forEach(function(key) {
                                                 errmsg = errmsg + detail[key][0] + "\n";
                                                  
                                          });
                                              }


                                      alert(errmsg);
                                    }

                                    else
                                    {
                                          new Noty({
                                          theme: 'mint',
                                          type: 'success' ,
                                          layout: 'topRight',
                                          text: 'Successfully updated. Update is waiting for Approval',
                                          timeout: 2500
                                        }).show();

                                     this.idList.splice(this.gridIdentification.Index, 1, newval)
                                     
                                    }
                                    
                           
                                    

                                  }).catch(function(error){
                                      console.log(error.message)
                                    
                                  });

                                
                                this.clearIDFields();
                                this.gridIdentification.isEdit = false;
                              

                                //end of start
                              }
                          })

                      }

                }
        

        

        

      },

      setBirthCertName()
      {
         if(this.showvar.isSame)
          {
           this.showvar.birthcertificate =  this.showvar.lastname + ' ' + this.showvar.extensionname + ', ' + this.showvar.firstname + ' ' + this.showvar.middlename
          }

          else
          {
           this.showvar.birthcertificate = '';
          }
      },


      savePersonal()
      {
        

        Swal({
                title: 'PERSONAL INFORMATION UPDATE',
                text: "You are about to save changes you made for Personal Profile. Proceed?",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: 'Proceed',
               
  				confirmButtonClass: 'btn btn-info',
                focusConfirm: true,
                focusCancel: false,
                cancelButtonText: 'Cancel',
  				cancelButtonClass: 'btn',
                reverseButtons: true,
                background: '#fff',
                width: '400px',
                padding: 0
            }).then((willProceed)=>{
                if (willProceed.value) {

                  const backgroundloading = this.$loading({
                        lock: true,
                        text: 'Please wait... This may take a while.',
                        spinner: 'el-icon-loading',
                        background: 'rgba(0, 0, 0, 0.7)'
                      });


                    let inf_umid = {}

                    Object.keys(this.sampleVariable).forEach(item => {
                      inf_umid[item] = this.showvar[item]
                    });

                      let data = new FormData()
                      data.set('personalinfo', JSON.stringify(inf_umid))
                       let vm = this

                      this.$refs.showvar.validate((valid)=>{
                          if(valid)
                          {
                                    axios.post(this.homeUrl+'/umidheader/update-umid-personal', data).then((result)=>{
                                    let res = result.data;
                                     console.log(res);
                                    backgroundloading.close();
                                    if(res.status=='saved')
                                    {
                                        new Noty({
                                                  theme: 'mint',
                                                  type: 'success' ,
                                                  layout: 'topRight',
                                                  text: 'Member Information Successfully Updated.',
                                                  timeout: 2500
                                              }).show();
                                      
                                    }

                                    else if(res.status=='failed')
                                    {
                                      let umiderror = res.error.umidapproval
                                             
                                                let errmsg = "<b>Ooops! Errors found. Kindlys fix.</b><br/><br/>";
                                                if(Object.keys(umiderror).length > 0){
                                                      Object.keys(umiderror).forEach(function(key) {
                                                        errmsg = errmsg + umiderror[key][0] + "<br/>";
                                                        vm.$refs[key].validateMessage = umiderror[key][0]
                                                        vm.$refs[key].validateState = "error"
                                                      
                                                });
                                                      new Noty({
                                                  theme: 'mint',
                                                  type: 'error' ,
                                                  layout: 'topRight',
                                                  text: errmsg,
                                                  timeout: 3000,
                                              //   closeWith: 'button'
                                              }).show();


                                            
                                                  //  this.$message.error();
                                                    }
                              
                                    }

                                    else
                                      {
                                        new Noty({
                                                  theme: 'mint',
                                                  type: 'error' ,
                                                  layout: 'topRight',
                                                  text: res.error.substring(0,200),
                                                  timeout: 3000,
                                              }).show();
                                        //console.log("im the result error", res)
                                      }
                                    

                                  }).catch(function(error){
                                    backgroundloading.close();
                                          new Noty({
                                                  theme: 'mint',
                                                  type: 'error' ,
                                                  layout: 'topRight',
                                                  text: error.message,
                                                  timeout: 3000,

                                              }).show();
                                    
                                  });
                          }
                         
                          else
                            {
                              backgroundloading.close();
                              let errMessage = "";
                              let x = 0;
                              _.forEach(this.$refs,(key)=>{
                 
                                if(x==3)
                                return false;
                                
                                if(typeof key.validateMessage !== 'undefined' && key.validateMessage !== "")
                                  {
                                  errMessage = errMessage + key.validateMessage + "<br/>";
                                  x++;
                                  }

                                
                              })
                            
                            new Noty({
                                                      theme: 'mint',
                                                      type: 'error' ,
                                                      layout: 'topRight',
                                                      text: errMessage,
                                                      timeout: 3000,
                                                  }).show();

                            
                              return false;
                            }
                      })
                     
                     
                
                }
            })

      },


      addVehicleType()
      {
        let newVehicle = {
          vehicleType: this.showvar.vehicleType,
          vehicleTypeLabel: this.vehicleType.find(x=>x.ID == this.showvar.vehicleType).VEHICLE_TYPE_DESC,
          plateNo: this.showvar.plateNo,
          vehicleIsUsed: this.showvar.vehicleIsUsed,
          vehicleIsUsedLabel: this.showvar.vehicleIsUsed ? 'YES' : 'NO',
          isNewVehicle: 'YES',
          ID: 0
        }


        this.vehicleMember.push(newVehicle);
        this.clearVehicleFields();
      },


      deleteIDRow(scope, rowIndex)
      {
        let res = confirm("You sure you want to remove  ID Type " + scope.row.idTypeDisplay + "?")
        if(res)
        {
              this.idList.splice(rowIndex, 1)
        }
      },

      deleteVehicleRow(scope, rowIndex)
      {
        let res = confirm("You sure you want to remove Vehicle Type " + scope.row.vehicleTypeLabel + "?")
        if(res)
        {
 
              this.vehicleMember.splice(rowIndex, 1)
              //this.idList.splice(rowIndex, 1)
        }

      },


      deleteFamilyRow(scope, rowIndex)
      {
        let res = confirm("You sure you want to remove " + scope.DepFirstName + " " + scope.DepLastName + " as a family affiliate?")
        if(res)
        {
              this.familyMember.splice(rowIndex, 1)
        }
      },


      populatePSIC(row)
      {
        this.showvar.PSIC = row.Code
        this.psiclabel = row.Description

      },

      populatePSOC(row)
      {
        this.psoclabel = row.Description
        this.showvar.PSOC = row.Code

      },

      populateDependent(row)
      {
      
        this.showvar.DepFirstName = row.firstname;
        this.showvar.DepLastName = row.lastname;
        this.showvar.DepMiddleName = row.middlename;
        this.showvar.depUMID = row.umid;
        this.showvar.DepBirthDate = row.birthday;
        this.showvar.DepContact = row.mobileNumber;
        this.showvar.Depcivilstatus = row.civilstatus;
        this.showvar.DepGender = row.gender;

      },


      clearIDFields()
      {
        this.showvar.idtype = null
        this.showvar.idnumber = null
        this.showvar.isLifetime = null
        this.showvar.DateIssued = null
        this.showvar.DateExpiry = null
        this.showvar.isUsed = true
        this.showvar.isNew = null
      },

      clearVehicleFields()
      {
        this.showvar.vehicleType = null
        this.showvar.plateNo = null
        this.showvar.vehicleIsUsed = true
        this.showvar.isNewVehicle = null
        this.showvar.ID = null
      },


      clearFamilyFields()
      {
        this.showvar.DepLastName = null
        this.showvar.DepFirstName = null
        this.showvar.DepMiddleName = null
        this.showvar.Relationship = null
        this.showvar.DepGender = null
        this.showvar.DepBirthDate = null
        this.showvar.IsBeneficiary = null
        this.showvar.IsBeneficiary = null
        this.showvar.IsDependent = null
        this.showvar.IsGuardian = null
        this.showvar.depUMID = null
        this.showvar.Depcivilstatus = null
        this.showvar.isDeceased = null
        this.showvar.DepContact = null
        this.showvar.isNewFam = null
        this.showvar.DependentsID = null

      },



      addFamilyMember()
      {
          let newFam = {
            DepLastName: this.showvar.DepLastName,
            DepFirstName: this.showvar.DepFirstName,
            DepMiddleName: this.showvar.DepMiddleName,
            DepGender: this.showvar.DepGender,
            DepBirthDate: moment(this.showvar.DepBirthDate).format('YYYY-MM-DD'),
            IsBeneficiary: this.showvar.IsBeneficiary ? 'YES' : 'NO', 
            IsDependent: this.showvar.IsDependent ? 'YES' : 'NO',
            IsGuardian: this.showvar.IsGuardian ? 'YES' : 'NO', 
            DepContact: this.showvar.DepContact,
            Depcivilstatus: this.showvar.Depcivilstatus,
            isDeceased: this.showvar.isDeceased ? 'YES' : 'NO',
            Relationship: this.showvar.Relationship,
            DepGenderLabel: this.clientGender.find(x=>x.id == this.showvar.DepGender).value,
            RelationshipLabel: this.relationship.find(x=>x.CodeID == this.showvar.Relationship).CodeValue, 
            DepcivilstatusLabel: this.civilStatus.find(x=>x.CivilStatusID == this.showvar.Depcivilstatus).CivilStatusName,
            depUMID: this.showvar.depUMID,
            DependentsID: 0,
            isNewFam: 'YES',

          }
          this.familyMember.push(newFam);
          this.clearFamilyFields();


      },




      addIdentification()
      {
          let filterkey = this.showvar.idtype
               let arrCount =  this.idList.filter(function (row) {
                            return row.idType == filterkey
                        });
               

                


                 if(!this.showvar.idtype || !this.showvar.idnumber)
                {
                 
                      new Noty({
                        theme: 'mint',
                        type: 'error' ,
                        layout: 'topRight',
                        text: 'Please fill in all necessary fields.',
                        timeout: 2500
                    }).show();
                }

               /* else if(!this.showvar.isLifetime && this.showvar.DateExpiry==null)
                {
                      new Noty({
                            theme: 'mint',
                            type: 'error' ,
                            layout: 'topRight',
                            text: 'Please provide date Expiry.',
                            timeout: 2500
                        }).show();
                }

                else if(!this.showvar.isLifetime && moment(this.showvar.DateIssued)>=moment(this.showvar.DateExpiry))
                {
                  new Noty({
                            theme: 'mint',
                            type: 'error' ,
                            layout: 'topRight',
                            text: 'Date Expiry cannot be greater than Date Issued.',
                            timeout: 2500
                        }).show();
                } */

                //VALIDATE IF MULTIPLE ENTRY
                else if(arrCount.length>=1)
                {
                    new Noty({
                        theme: 'mint',
                        type: 'error' ,
                        layout: 'topRight',
                        text: 'Multiple ID of the same Type.',
                        timeout: 2500
                    }).show();
                }
                



                else
                {
                    this.showvar.DateExpiry = this.showvar.DateExpiry==null ? '01/01/1900' : this.showvar.DateExpiry;
                    this.showvar.DateIssued = this.showvar.DateIssued==null ? '01/01/1900' : this.showvar.DateIssued;
                    let newval = {idType: this.showvar.idtype, idNumber: this.showvar.idnumber, isLifetime: this.showvar.isLifetime ? 'YES' : 'NO',
                                dateIssued: moment(this.showvar.DateIssued).format('YYYY-MM-DD'), dateExpiry: moment(this.showvar.DateExpiry).format('YYYY-MM-DD'), isUsed: this.showvar.isUsed ? 'YES' : 'NO',
                                idTypeDisplay: this.idtype.find(x=>x.CodeID == this.showvar.idtype).CodeValue, idcount: this.idIndex, IndexId: 0, isNew: 'YES'
                                };
                  this.idIndex++;
                  this.idList.push(newval);
                  this.clearIDFields();
                }



      },


       populateField(row){

            this.showvar.birthregion = row.region;
            this.showvar.birthprovince = row.province;
            this.showvar.birthcity = row.city;
            this.showvar.birthbarangay = row.barangay;  
            //for labels
            this.placeLabel.birthPlace.barangay = row.barangaytext;
            this.placeLabel.birthPlace.city = row.citytext;
            this.placeLabel.birthPlace.province = row.provincetext;
            this.placeLabel.birthPlace.region = row.regiontext;  

      },


       populateFieldPresentAddress(row){

            this.showvar.p_addressRegion = row.region;
            this.showvar.p_addressProvince = row.province;
            this.showvar.p_addressCity = row.city;
            this.showvar.p_addressBarangay = row.barangay;  
            //for labels
            this.placeLabel.presentPlace.barangay = row.barangaytext;
            this.placeLabel.presentPlace.city = row.citytext;
            this.placeLabel.presentPlace.province = row.provincetext;
            this.placeLabel.presentPlace.region = row.regiontext;  

      },


      populateFieldPermanentAddress(row){

            this.showvar.addressRegion = row.region;
            this.showvar.addressProvince = row.province;
            this.showvar.addressCity = row.city;
            this.showvar.addressBarangay = row.barangay;  
            //for labels
            this.placeLabel.permanentPlace.barangay = row.barangaytext;
            this.placeLabel.permanentPlace.city = row.citytext;
            this.placeLabel.permanentPlace.province = row.provincetext;
            this.placeLabel.permanentPlace.region = row.regiontext;  

      },


 

      clearFields()
      {
          this.showvar.firstname = ""
          this.showvar.middlename = ""
          this.showvar.lastname = ""
          this.showvar.birthday = ""
          this.showvar.contact_no = ""
      },

      clearErrorFields(refname)
      {
        let vm = this
        
       vm.$refs[refname].validateState = ""
       vm.$refs[refname].validateMessage = ""
     
      },

  

    



    }
  
}
</script>
