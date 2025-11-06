<template>
     <el-dialog  :visible.sync="dialogVisible"  width="85%" top = "20px" @close="closeModal"> 
         <h5 slot="title"><i class="el-icon-info"></i> {{model.module}} | Details</h5>
               
                <el-row >
                        <el-col :span="4">
                           <dl>
                                <dt>Updated by</dt>
                                <dd>Harold Calio</dd> <hr/>
                                <dt>Date Updated</dt>
                                <dd>9/11/2001</dd>
                                
                            </dl>
                            <el-row>
                                <el-button @click="handleEdit" type="success" icon="el-icon-check" circle></el-button>
                                <el-button type="danger" icon="el-icon-delete" circle></el-button>
                            </el-row>
                        </el-col>

                        <el-col :span="20">
                            <div v-loading = "isGettingData">
                                <el-tabs :tab-position="tabPosition">
                                <el-tab-pane label="Personal Info">
                                        <table class="table no-margin">
                                        <thead>
                                        <tr>
                                            <th>Column</th>
                                            <th>State</th>
                                            <th>Current</th>
                                            <th>Updated</th>
                                        </tr>
                                        </thead>
                                        <tbody >
                                        <tr>
                                            <td><b class="text-light-blue">FIRSTNAME</b></td>
                                            <td><span class="label" v-bind:class="[currentState.firstname == updatedState.firstname ? 'label-info' : 'label-success' ]">{{currentState.firstname == updatedState.firstname ? 'Unchanged' : 'Changed' }}</span></td>
                                            <td>{{currentState.firstname}}</td>
                                            <td>{{updatedState.firstname}}</td>
                                        </tr>
                                        <tr>
                                            <td><b class="text-light-blue">MIDDLENAME</b></td>
                                            <td><span class="label" v-bind:class="[currentState.middlename == updatedState.middlename ? 'label-info' : 'label-success' ]">{{currentState.middlename == updatedState.middlename ? 'Unchanged' : 'Changed' }}</span></td>
                                            <td>{{currentState.middlename}}</td>
                                            <td>{{updatedState.middlename}}</td>
                                        </tr>
                                        <tr>
                                            <td><b class="text-light-blue">LASTNAME</b></td>
                                            <td><span class="label" v-bind:class="[currentState.lastname == updatedState.lastname ? 'label-info' : 'label-success' ]">{{currentState.lastname == updatedState.lastname ? 'Unchanged' : 'Changed' }}</span></td>
                                            <td>{{currentState.lastname}}</td>
                                            <td>{{updatedState.lastname}}</td>
                                        </tr>
                                         <tr>
                                            <td><b class="text-light-blue">EXTENSION NAME</b></td>
                                            <td><span class="label" v-bind:class="[currentState.extensionname == updatedState.extensionname ? 'label-info' : 'label-success' ]">{{currentState.extensionname == updatedState.extensionname ? 'Unchanged' : 'Changed' }}</span></td>
                                            <td>{{currentState.extensionname}}</td>
                                            <td>{{updatedState.extensionname}}</td>
                                        </tr>
                                        
                                        <tr>
                                            <td><b class="text-light-blue">BIRTHDAY</b></td>
                                            <td><span class="label" v-bind:class="[currentState.birthday == updatedState.birthday ? 'label-info' : 'label-success' ]">{{currentState.birthday == updatedState.birthday ? 'Unchanged' : 'Changed' }}</span></td>
                                            <td>{{currentState.birthday}}</td>
                                            <td>{{updatedState.birthday}}</td>
                                        </tr>

                                        <tr>
                                            <td><b class="text-light-blue">RELIGIOUS VIEWS</b></td>
                                            <td><span class="label" v-bind:class="[currentState.religion == updatedState.religion ? 'label-info' : 'label-success' ]">{{currentState.religion == updatedState.religion ? 'Unchanged' : 'Changed' }}</span></td>
                                            <td>{{currentState.religion}}</td>
                                            <td>{{updatedState.religion}}</td>
                                        </tr>

                                        <tr>
                                            <td><b class="text-light-blue">NATIONALITY</b></td>
                                            <td><span class="label" v-bind:class="[currentState.nationality == updatedState.nationality ? 'label-info' : 'label-success' ]">{{currentState.nationality == updatedState.nationality ? 'Unchanged' : 'Changed' }}</span></td>
                                            <td>{{currentState.nationality}}</td>
                                            <td>{{updatedState.nationality}}</td>
                                        </tr>

                                        <tr>
                                            <td><b class="text-light-blue">COUNTRY</b></td>
                                            <td><span class="label" v-bind:class="[currentState.country == updatedState.country ? 'label-info' : 'label-success' ]">{{currentState.country == updatedState.country ? 'Unchanged' : 'Changed' }}</span></td>
                                            <td>{{currentState.country}}</td>
                                            <td>{{updatedState.country}}</td>
                                        </tr>

                                        <tr>
                                            <td><b class="text-light-blue">CIVIL STATUS</b></td>
                                            <td><span class="label" v-bind:class="[currentState.civilstatus == updatedState.civilstatus ? 'label-info' : 'label-success' ]">{{currentState.civilstatus == updatedState.civilstatus ? 'Unchanged' : 'Changed' }}</span></td>
                                            <td>{{currentState.civilstatus}}</td>
                                            <td>{{updatedState.civilstatus}}</td>
                                        </tr>

                                        <tr>
                                            <td><b class="text-light-blue">NAME (as appeared in BC)</b></td>
                                            <td><span class="label" v-bind:class="[currentState.birthcertificate == updatedState.birthcertificate ? 'label-info' : 'label-success' ]">{{currentState.birthcertificate == updatedState.birthcertificate ? 'Unchanged' : 'Changed' }}</span></td>
                                            <td>{{currentState.birthcertificate}}</td>
                                            <td>{{updatedState.birthcertificate}}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="4">
                                               <center style="font-style:bold;" class="text-green"> MOTHER'S MAIDEN NAME</center>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><b class="text-light-blue">Mother Firstname</b></td>
                                            <td><span class="label" v-bind:class="[currentState.motherfirstname == updatedState.motherfirstname ? 'label-info' : 'label-success' ]">{{currentState.motherfirstname == updatedState.motherfirstname ? 'Unchanged' : 'Changed' }}</span></td>
                                            <td>{{currentState.motherfirstname}}</td>
                                            <td>{{updatedState.motherfirstname}}</td>
                                        </tr>

                                        <tr>
                                            <td><b class="text-light-blue">Mother Middlename</b></td>
                                            <td><span class="label" v-bind:class="[currentState.mothermiddlename == updatedState.mothermiddlename ? 'label-info' : 'label-success' ]">{{currentState.mothermiddlename == updatedState.mothermiddlename ? 'Unchanged' : 'Changed' }}</span></td>
                                            <td>{{currentState.mothermiddlename}}</td>
                                            <td>{{updatedState.mothermiddlename}}</td>
                                        </tr>

                                        <tr>
                                            <td><b class="text-light-blue">Mother Lastname</b></td>
                                            <td><span class="label" v-bind:class="[currentState.motherlastname == updatedState.motherlastname ? 'label-info' : 'label-success' ]">{{currentState.motherlastname == updatedState.motherlastname ? 'Unchanged' : 'Changed' }}</span></td>
                                            <td>{{currentState.motherlastname}}</td>
                                            <td>{{updatedState.motherlastname}}</td>
                                        </tr>

                                       

                                        </tbody>
                                        </table>

                                </el-tab-pane>
                                <el-tab-pane label="Contacts">
                                         <table class="table no-margin">
                                            <thead>
                                            <tr>
                                                <th>Column</th>
                                                <th>State</th>
                                                <th>Current</th>
                                                <th>Updated</th>
                                            </tr>
                                            </thead>
                                            <tbody >
                                            <tr>
                                                <td><b class="text-light-blue">Mobile No.</b></td>
                                                <td><span class="label" v-bind:class="[currentState.mobileNumber == updatedState.mobileNumber ? 'label-info' : 'label-success' ]">{{currentState.mobileNumber == updatedState.mobileNumber ? 'Unchanged' : 'Changed' }}</span></td>
                                                <td>{{currentState.mobileNumber}}</td>
                                                <td>{{updatedState.mobileNumber}}</td>
                                            </tr>
                                            <tr>
                                                <td><b class="text-light-blue">Home No.</b></td>
                                                <td><span class="label" v-bind:class="[currentState.homeNumber == updatedState.homeNumber ? 'label-info' : 'label-success' ]">{{currentState.homeNumber == updatedState.homeNumber ? 'Unchanged' : 'Changed' }}</span></td>
                                                <td>{{currentState.homeNumber}}</td>
                                                <td>{{updatedState.homeNumber}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Office No.</b></td>
                                                <td><span class="label" v-bind:class="[currentState.officeNumber == updatedState.officeNumber ? 'label-info' : 'label-success' ]">{{currentState.officeNumber == updatedState.officeNumber ? 'Unchanged' : 'Changed' }}</span></td>
                                                <td>{{currentState.officeNumber}}</td>
                                                <td>{{updatedState.officeNumber}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Email Addr.</b></td>
                                                <td><span class="label" v-bind:class="[currentState.email == updatedState.email ? 'label-info' : 'label-success' ]">{{currentState.email == updatedState.email ? 'Unchanged' : 'Changed' }}</span></td>
                                                <td>{{currentState.email}}</td>
                                                <td>{{updatedState.email}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Home Abroad</b></td>
                                                <td><span class="label" v-bind:class="[currentState.homeAbroad == updatedState.homeAbroad ? 'label-info' : 'label-success' ]">{{currentState.homeAbroad == updatedState.homeAbroad ? 'Unchanged' : 'Changed' }}</span></td>
                                                <td>{{currentState.homeAbroad}}</td>
                                                <td>{{updatedState.homeAbroad}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Mobile Abroad</b></td>
                                                <td><span class="label" v-bind:class="[currentState.mobileAbroad == updatedState.mobileAbroad ? 'label-info' : 'label-success' ]">{{currentState.mobileAbroad == updatedState.mobileAbroad ? 'Unchanged' : 'Changed' }}</span></td>
                                                <td>{{currentState.mobileAbroad}}</td>
                                                <td>{{updatedState.mobileAbroad}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Business Direct</b></td>
                                                <td><span class="label" v-bind:class="[currentState.businessDirect == updatedState.businessDirect ? 'label-info' : 'label-success' ]">{{currentState.businessDirect == updatedState.businessDirect ? 'Unchanged' : 'Changed' }}</span></td>
                                                <td>{{currentState.businessDirect}}</td>
                                                <td>{{updatedState.businessDirect}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Business Trunk</b></td>
                                                <td><span class="label" v-bind:class="[currentState.businessTrunk == updatedState.businessTrunk ? 'label-info' : 'label-success' ]">{{currentState.businessTrunk == updatedState.businessTrunk ? 'Unchanged' : 'Changed' }}</span></td>
                                                <td>{{currentState.businessTrunk}}</td>
                                                <td>{{updatedState.businessTrunk}}</td>
                                            </tr>
                                            </tbody>
                                        </table>

                                </el-tab-pane>
                                <el-tab-pane label="Addresses">
                                    <el-tabs type="border-card">
                                        <el-tab-pane label="Birthplace">
                                            <table class="table no-margin">
                                                <thead>
                                                <tr>
                                                    <th>Column</th>
                                                    <th>State</th>
                                                    <th>Current</th>
                                                    <th>Updated</th>
                                                </tr>
                                                </thead>
                                                <tbody >
                                                <tr>
                                                    <td><b class="text-light-blue">Region</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.birthregion == updatedState.birthregion ? 'label-info' : 'label-success' ]">{{currentState.birthregion == updatedState.birthregion ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.birthregion}}</td>
                                                    <td>{{updatedState.birthregion}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">City</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.birthcity == updatedState.birthcity ? 'label-info' : 'label-success' ]">{{currentState.birthcity == updatedState.birthcity ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.birthcity}}</td>
                                                    <td>{{updatedState.birthcity}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">Barangay</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.birthbarangay == updatedState.birthbarangay ? 'label-info' : 'label-success' ]">{{currentState.birthbarangay == updatedState.birthbarangay ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.birthbarangay}}</td>
                                                    <td>{{updatedState.birthbarangay}}</td>
                                                </tr>
                                                </tbody>
                                            </table>

                                        </el-tab-pane>
                                        <el-tab-pane label="Permanent">
                                                <table class="table no-margin">
                                            <thead>
                                            <tr>
                                                <th>Column</th>
                                                <th>State</th>
                                                <th>Current</th>
                                                <th>Updated</th>
                                            </tr>
                                            </thead>
                                            <tbody >
                                            <tr>
                                                <td><b class="text-light-blue">Room No.</b></td>
                                                <td><span class="label" v-bind:class="[currentState.roomNo == updatedState.roomNo ? 'label-info' : 'label-success' ]">{{currentState.roomNo == updatedState.roomNo ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.roomNo}}</td>
                                                <td>{{updatedState.roomNo}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Bldg. Name</b></td>
                                                <td><span class="label" v-bind:class="[currentState.bldgName == updatedState.bldgName ? 'label-info' : 'label-success' ]">{{currentState.bldgName == updatedState.bldgName ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.bldgName}}</td>
                                                <td>{{updatedState.bldgName}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Phase</b></td>
                                                <td><span class="label" v-bind:class="[currentState.phase == updatedState.phase ? 'label-info' : 'label-success' ]">{{currentState.phase == updatedState.phase ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.phase}}</td>
                                                <td>{{updatedState.phase}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">House No.</b></td>
                                                <td><span class="label" v-bind:class="[currentState.houseNo == updatedState.houseNo ? 'label-info' : 'label-success' ]">{{currentState.houseNo == updatedState.houseNo ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.houseNo}}</td>
                                                <td>{{updatedState.houseNo}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Purok</b></td>
                                                <td><span class="label" v-bind:class="[currentState.Purok == updatedState.Purok ? 'label-info' : 'label-success' ]">{{currentState.Purok == updatedState.Purok ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.Purok}}</td>
                                                <td>{{updatedState.Purok}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Subdivision</b></td>
                                                <td><span class="label" v-bind:class="[currentState.subdivision == updatedState.subdivision ? 'label-info' : 'label-success' ]">{{currentState.subdivision == updatedState.subdivision ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.subdivision}}</td>
                                                <td>{{updatedState.subdivision}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Region</b></td>
                                                <td><span class="label" v-bind:class="[currentState.addressRegion == updatedState.addressRegion ? 'label-info' : 'label-success' ]">{{currentState.addressRegion == updatedState.addressRegion ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.addressRegion}}</td>
                                                <td>{{updatedState.addressRegion}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Province</b></td>
                                                <td><span class="label" v-bind:class="[currentState.addressProvince == updatedState.addressProvince ? 'label-info' : 'label-success' ]">{{currentState.addressProvince == updatedState.addressProvince ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.addressProvince}}</td>
                                                <td>{{updatedState.addressProvince}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">City</b></td>
                                                <td><span class="label" v-bind:class="[currentState.addressCity == updatedState.addressCity ? 'label-info' : 'label-success' ]">{{currentState.addressCity == updatedState.addressCity ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.addressCity}}</td>
                                                <td>{{updatedState.addressCity}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Barangay</b></td>
                                                <td><span class="label" v-bind:class="[currentState.addressBarangay == updatedState.addressBarangay ? 'label-info' : 'label-success' ]">{{currentState.addressBarangay == updatedState.addressBarangay ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.addressBarangay}}</td>
                                                <td>{{updatedState.addressBarangay}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Date Occupied</b></td>
                                                <td><span class="label" v-bind:class="[currentState.addressDateOccupied == updatedState.addressDateOccupied ? 'label-info' : 'label-success' ]">{{currentState.addressDateOccupied == updatedState.addressDateOccupied ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.addressDateOccupied}}</td>
                                                <td>{{updatedState.addressDateOccupied}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Zipcode</b></td>
                                                <td><span class="label" v-bind:class="[currentState.addressZipCode == updatedState.addressZipCode ? 'label-info' : 'label-success' ]">{{currentState.addressZipCode == updatedState.addressZipCode ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.addressZipCode}}</td>
                                                <td>{{updatedState.addressZipCode}}</td>
                                            </tr>
                                           
                                            </tbody>
                                        </table>

                                        </el-tab-pane>
                                        <el-tab-pane label="Present">
                                                    <table class="table no-margin">
                                            <thead>
                                            <tr>
                                                <th>Column</th>
                                                <th>State</th>
                                                <th>Current</th>
                                                <th>Updated</th>
                                            </tr>
                                            </thead>
                                            <tbody >
                                            <tr>
                                                <td><b class="text-light-blue">Room No.</b></td>
                                                <td><span class="label" v-bind:class="[currentState.p_roomNo == updatedState.p_roomNo ? 'label-info' : 'label-success' ]">{{currentState.p_roomNo == updatedState.p_roomNo ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.p_roomNo}}</td>
                                                <td>{{updatedState.p_roomNo}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Bldg. Name</b></td>
                                                <td><span class="label" v-bind:class="[currentState.p_bldgname == updatedState.p_bldgname ? 'label-info' : 'label-success' ]">{{currentState.p_bldgname == updatedState.p_bldgname ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.p_bldgname}}</td>
                                                <td>{{updatedState.p_bldgname}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Phase</b></td>
                                                <td><span class="label" v-bind:class="[currentState.p_phase == updatedState.p_phase ? 'label-info' : 'label-success' ]">{{currentState.p_phase == updatedState.p_phase ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.p_phase}}</td>
                                                <td>{{updatedState.p_phase}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">House No.</b></td>
                                                <td><span class="label" v-bind:class="[currentState.p_houseNo == updatedState.p_houseNo ? 'label-info' : 'label-success' ]">{{currentState.p_houseNo == updatedState.p_houseNo ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.p_houseNo}}</td>
                                                <td>{{updatedState.p_houseNo}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Purok</b></td>
                                                <td><span class="label" v-bind:class="[currentState.p_Purok == updatedState.p_Purok ? 'label-info' : 'label-success' ]">{{currentState.p_Purok == updatedState.p_Purok ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.p_Purok}}</td>
                                                <td>{{updatedState.p_Purok}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Subdivision</b></td>
                                                <td><span class="label" v-bind:class="[currentState.p_subdivision == updatedState.p_subdivision ? 'label-info' : 'label-success' ]">{{currentState.p_subdivision == updatedState.p_subdivision ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.p_subdivision}}</td>
                                                <td>{{updatedState.p_subdivision}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Region</b></td>
                                                <td><span class="label" v-bind:class="[currentState.p_addressRegion == updatedState.p_addressRegion ? 'label-info' : 'label-success' ]">{{currentState.p_addressRegion == updatedState.p_addressRegion ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.p_addressRegion}}</td>
                                                <td>{{updatedState.p_addressRegion}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Province</b></td>
                                                <td><span class="label" v-bind:class="[currentState.p_addressProvince == updatedState.p_addressProvince ? 'label-info' : 'label-success' ]">{{currentState.p_addressProvince == updatedState.p_addressProvince ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.p_addressProvince}}</td>
                                                <td>{{updatedState.p_addressProvince}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">City</b></td>
                                                <td><span class="label" v-bind:class="[currentState.p_addressCity == updatedState.p_addressCity ? 'label-info' : 'label-success' ]">{{currentState.p_addressCity == updatedState.p_addressCity ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.p_addressCity}}</td>
                                                <td>{{updatedState.p_addressCity}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Barangay</b></td>
                                                <td><span class="label" v-bind:class="[currentState.p_addressBarangay == updatedState.p_addressBarangay ? 'label-info' : 'label-success' ]">{{currentState.p_addressBarangay == updatedState.p_addressBarangay ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.p_addressBarangay}}</td>
                                                <td>{{updatedState.p_addressBarangay}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Date Occupied</b></td>
                                                <td><span class="label" v-bind:class="[currentState.p_addressDateOccupied == updatedState.p_addressDateOccupied ? 'label-info' : 'label-success' ]">{{currentState.p_addressDateOccupied == updatedState.p_addressDateOccupied ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.p_addressDateOccupied}}</td>
                                                <td>{{updatedState.p_addressDateOccupied}}</td>
                                            </tr>
                                             <tr>
                                                <td><b class="text-light-blue">Zipcode</b></td>
                                                <td><span class="label" v-bind:class="[currentState.p_addressZipcode == updatedState.p_addressZipcode ? 'label-info' : 'label-success' ]">{{currentState.p_addressZipcode == updatedState.p_addressZipcode ? 'Unchanged' : 'Changed' }}</span></td>   
                                                <td>{{currentState.p_addressZipcode}}</td>
                                                <td>{{updatedState.p_addressZipcode}}</td>
                                            </tr>
                                           
                                            </tbody>
                                        </table>
                                        </el-tab-pane>
                                        
                                    </el-tabs>
                                    
                                </el-tab-pane>
                                <el-tab-pane label="Employment">
                                            <table class="table no-margin">
                                                <thead>
                                                <tr>
                                                    <th>Column</th>
                                                    <th>State</th>
                                                    <th>Current</th>
                                                    <th>Updated</th>
                                                </tr>
                                                </thead>
                                                <tbody >
                                                <tr>
                                                    <td><b class="text-light-blue">EMPLOYER</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.employer == updatedState.employer ? 'label-info' : 'label-success' ]">{{currentState.employer == updatedState.employer ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.employer}}</td>
                                                    <td>{{updatedState.employer}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">SALARY TYPE</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.salaryType == updatedState.salaryType ? 'label-info' : 'label-success' ]">{{currentState.salaryType == updatedState.salaryType ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.salaryType}}</td>
                                                    <td>{{updatedState.salaryType}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">POSITION</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.position == updatedState.position ? 'label-info' : 'label-success' ]">{{currentState.position == updatedState.position ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.position}}</td>
                                                    <td>{{updatedState.position}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">OTHER POSITION</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.otherPosition == updatedState.otherPosition ? 'label-info' : 'label-success' ]">{{currentState.otherPosition == updatedState.otherPosition ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.otherPosition}}</td>
                                                    <td>{{updatedState.otherPosition}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">SEGMENT</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.segment == updatedState.segment ? 'label-info' : 'label-success' ]">{{currentState.segment == updatedState.segment ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.segment}}</td>
                                                    <td>{{updatedState.segment}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">DATE HIRED</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.dateHired == updatedState.dateHired ? 'label-info' : 'label-success' ]">{{currentState.dateHired == updatedState.dateHired ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.dateHired}}</td>
                                                    <td>{{updatedState.dateHired}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">REG. DATE</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.regularization == updatedState.regularization ? 'label-info' : 'label-success' ]">{{currentState.regularization == updatedState.regularization ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.regularization}}</td>
                                                    <td>{{updatedState.regularization}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">ADDRESS</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.addressEmployer == updatedState.addressEmployer ? 'label-info' : 'label-success' ]">{{currentState.addressEmployer == updatedState.addressEmployer ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.addressEmployer}}</td>
                                                    <td>{{updatedState.addressEmployer}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">CONTACT NO.</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.contactNoEmployer == updatedState.contactNoEmployer ? 'label-info' : 'label-success' ]">{{currentState.contactNoEmployer == updatedState.contactNoEmployer ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.contactNoEmployer}}</td>
                                                    <td>{{updatedState.contactNoEmployer}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">PSIC</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.PSIC == updatedState.PSIC ? 'label-info' : 'label-success' ]">{{currentState.PSIC == updatedState.PSIC ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.PSIC}}</td>
                                                    <td>{{updatedState.PSIC}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">PSOC</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.PSOC == updatedState.PSOC ? 'label-info' : 'label-success' ]">{{currentState.PSOC == updatedState.PSOC ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.PSOC}}</td>
                                                    <td>{{updatedState.PSOC}}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4">
                                                    <center style="font-style:bold;" class="text-green"> OFW </center>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">LAND BASED</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.landBased == updatedState.landBased ? 'label-info' : 'label-success' ]">{{currentState.landBased == updatedState.landBased ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.landBased}}</td>
                                                    <td>{{updatedState.landBased}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">SEA BASED</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.seaBased == updatedState.seaBased ? 'label-info' : 'label-success' ]">{{currentState.seaBased == updatedState.seaBased ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.seaBased}}</td>
                                                    <td>{{updatedState.seaBased}}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4">
                                                    <center style="font-style:bold;" class="text-green"> BUSINESS </center>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">NAME</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.businessName == updatedState.businessName ? 'label-info' : 'label-success' ]">{{currentState.businessName == updatedState.businessName ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.businessName}}</td>
                                                    <td>{{updatedState.businessName}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">DATE STARTED</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.businessDateStart == updatedState.businessDateStart ? 'label-info' : 'label-success' ]">{{currentState.businessDateStart == updatedState.businessDateStart ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.businessDateStart}}</td>
                                                    <td>{{updatedState.businessDateStart}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">ADDRESS</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.businessAddress == updatedState.businessAddress ? 'label-info' : 'label-success' ]">{{currentState.businessAddress == updatedState.businessAddress ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.businessAddress}}</td>
                                                    <td>{{updatedState.businessAddress}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">BUSINESS TYPE</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.businessType == updatedState.businessType ? 'label-info' : 'label-success' ]">{{currentState.businessType == updatedState.businessType ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.businessType}}</td>
                                                    <td>{{updatedState.businessType}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">CONTACT NO.</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.businessContactNo == updatedState.businessContactNo ? 'label-info' : 'label-success' ]">{{currentState.businessContactNo == updatedState.businessContactNo ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.businessContactNo}}</td>
                                                    <td>{{updatedState.businessContactNo}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">INCOME BRACKET</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.incomeBracket == updatedState.incomeBracket ? 'label-info' : 'label-success' ]">{{currentState.incomeBracket == updatedState.incomeBracket ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.incomeBracket}}</td>
                                                    <td>{{updatedState.incomeBracket}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">OCCUPATION STATUS</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.occupationStatus == updatedState.occupationStatus ? 'label-info' : 'label-success' ]">{{currentState.occupationStatus == updatedState.occupationStatus ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.occupationStatus}}</td>
                                                    <td>{{updatedState.occupationStatus}}</td>
                                                </tr>
                                                <tr>
                                                    <td><b class="text-light-blue">INCOME SOURCE</b></td>
                                                    <td><span class="label" v-bind:class="[currentState.sourceIncome == updatedState.sourceIncome ? 'label-info' : 'label-success' ]">{{currentState.sourceIncome == updatedState.sourceIncome ? 'Unchanged' : 'Changed' }}</span></td>
                                                    <td>{{currentState.sourceIncome}}</td>
                                                    <td>{{updatedState.sourceIncome}}</td>
                                                </tr>
                                                </tbody>
                                            </table>

                                </el-tab-pane>
                            </el-tabs>
                         </div>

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

                axios.post(this.$baseUrl+'/umidheader/get-header-for-update', data).then((result) => {
                        let res = result.data
                        let type = ""
                        let message = ""
                    
                        
                        this.currentState = res.currentData[0]
                        this.updatedState = res.updatedData[0]
                        this.isGettingData = false
                    //    console.log(this.currentState)
                      //  console.log(this.updatedState)
                    }).catch(function (error) {
                        console.log(error);
                        if(error.response.status == 403)
                            location.reload()
                    })

        },

        handleEdit(){
             console.log('hey im going back')
             this.$emit('select', this.model)
             this.dialogVisible = false
            }

    },



    mixins: [dialogComponent], 
}
</script>
